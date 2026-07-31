@extends('admin.layouts.layout')
@section('title', __('waste_management.add_waste_subcategory_title'))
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
            <!--end breadcrumb-->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('waste_management.add_subcategory_modal') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('waste_subcategory/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form action="{{ admin_url('waste_subcategory/add/submit') }}" method="POST"
                                    id="waste_subcategory">
                                    @csrf
                                    <div class="row border rounded m-2 p-3 mb-4">
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('waste_management.select_main_category') }}</label>
                                                <select name="main_category_id" id="main_category_id"
                                                    class="form-control  select2" style="width: 100%">
                                                    <option value="">{{ __('waste_management.select_main_category') }}</option>
                                                    @foreach ($mainCategories as $category)
                                                        <option value="{{ encryptId($category->was_main_cat_id) }}">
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
                                            <label for="" class="fw-bold p-2 " style="font-size:18px;"
                                                id="card-header-box">{{ __('waste_management.sub_category_data') }}</label>
                                            <button type="button" class="btn btn-warning btn-sm me-2"
                                                id="addMoreSubCategory">
                                                <i class="fas fa-plus"></i> {{ __('waste_management.add_sub_category_btn') }}
                                            </button>
                                        </div>
                                        <div class="col-md-12 sub-category-row">
                                            <div class="form-group form-input">
                                                <input type="text" name="sub_categories[0][name]" class="form-control"
                                                    placeholder="{{ __('waste_management.enter_sub_category') }}">
                                                @error('sub_categories.0.name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div id="additionalSubCategories"></div><br>
                                        <div class="submit-button" style="text-align: center;">
                                            <x-button-submit class="submit"></x-button-submit>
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
            // Reset form handler
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
            // ===== Duplicate Check Inside Form =====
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
            <div class="col-md-12 sub-category-row mt-3">
                <div class="form-group form-input">
                    <div class="input-group">
                        <input type="text" name="sub_categories[${rowCount}][name]" class="form-control sub-category-input" placeholder="{{ __('waste_management.enter_sub_category') }}">
                        <button type="button" class="btn btn-danger remove-row">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div><br>
            </div>
        `);
                $('#additionalSubCategories').append(newRow);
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
        $('#main_category_id').change(function() {
            $('input[name^="sub_categories["][name$="[name]"]').each(function() {
                $(this).valid();
            });
        });
    </script>
@endpush
