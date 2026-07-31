@extends('admin.layouts.layout')
@section('title', __('ptw.edit_check_points'))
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
                            <li class="breadcrumb-item">{{ __('ptw.ptw') }}</li>
                            <li class="breadcrumb-item">{{ __('ptw.master') }}</li>
                            <li class="breadcrumb-item">{{ __('ptw.excavation_work_permit') }}</li>
                            <li class="breadcrumb-item active"><a
                                    href="{{ admin_url('ptw/exc_checkpoints_list/list') }}">{{ __('ptw.check_points_list') }}</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('ptw.edit_check_points') }}</li>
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
                                            <h5 class="card-title">{{ __('ptw.add_check_points') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('ptw/exc_checkpoints_list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="check_point_edit" method="POST"
                                    action="{{ admin_url('ptw/check_point/edit/submit') }}" autocomplete="off">
                                    @csrf
                                    <div class="row g-3 border rounded m-2 p-3">

                                        {{-- CATEGORY --}}
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('ptw.label_category') }}</label>
                                                <select name="category" id="category" class="form-control select2">
                                                    <option value="">{{ __('ptw.select_category') }}</option>
                                                    @foreach ($categoryList as $category)
                                                        <option value="{{ encryptId($category->id) }}"
                                                            {{ $category->id == $category_id ? 'selected' : '' }}>
                                                            {{ $category->category }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-8"></div>

                                        {{-- HEADER --}}
                                        <div class="col-12">
                                            <div
                                                class="container-bg d-flex justify-content-between align-items-center p-2 rounded">
                                                <h5 class="mb-0">{{ __('ptw.col_check_points') }}</h5>
                                                <button type="button" class="btn btn-success btn-sm addMore">
                                                    <i class="fa fa-plus-square"></i> {{ __('common.add_more') }}
                                                </button>
                                            </div>
                                        </div>

                                        {{-- CHECK POINTS --}}
                                        <div class="col-12" id="subcat-section">

                                            @foreach ($subcategorydatas as $i => $row)
                                                <div class="row subcat-box mt-2 align-items-center g-2">

                                                    {{-- ID for update --}}
                                                    <input type="hidden" name="subcategorydata[{{ $i }}][id]"
                                                        value="{{ encryptId($row->id) }}">

                                                    <div class="col-md-6">
                                                        <div class="form-input">
                                                            <input type="text"
                                                                name="subcategorydata[{{ $i }}][text]"
                                                                class="form-control" value="{{ $row->subcategorydata }}"
                                                                placeholder="{{ __('ptw.placeholder_check_point') }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-input">
                                                            <select name="subcategorydata[{{ $i }}][required]"
                                                                class="form-control select2">
                                                                <option value="1"
                                                                    {{ $row->required_status == '1' ? 'selected' : '' }}>
                                                                    Yes</option>
                                                                <option value="2"
                                                                    {{ $row->required_status == '2' ? 'selected' : '' }}>No
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-1 ps-1 d-flex align-items-center">
                                                        <button type="button" class="btn btn-danger delete-subcat">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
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

            let index = {{ count($subcategorydatas) - 1 }};

            $('.select2').select2();

            $.validator.addMethod("uniqueCheckpointInForm", function(value, element) {

                let currentVal = value.trim().toLowerCase();
                let isDuplicate = false;

                $('input[name$="[text]"]').not(element).each(function() {

                    if ($(this).val().trim().toLowerCase() === currentVal) {
                        isDuplicate = true;
                        return false;
                    }

                });

                return !isDuplicate;

            }, "{{ __('ptw.duplicate_check_point') }}");

            // INIT VALIDATOR FIRST
            var validator = $('#check_point_edit').validate({
                ignore: [],
                errorElement: 'span',
                errorClass: 'text-danger mt-1 d-block',

                rules: {
                    category: {
                        required: true
                    }
                },

                messages: {
                    category: {
                        required: "{{ __('ptw.ptw_category_req') }}"
                    }
                },

                errorPlacement: function(error, element) {
                    if (element.hasClass('select2')) {
                        error.insertAfter(element.next('.select2'));
                    } else {
                        error.appendTo(element.closest('.form-input'));
                    }
                },

                highlight: function(element) {
                    $(element).addClass('is-invalid');
                    if ($(element).hasClass('select2')) {
                        $(element).next('.select2')
                            .find('.select2-selection')
                            .addClass('is-invalid');
                    }
                },

                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                    if ($(element).hasClass('select2')) {
                        $(element).next('.select2')
                            .find('.select2-selection')
                            .removeClass('is-invalid');
                    }
                }
            });

            // ADD VALIDATION FOR EXISTING ROWS (AFTER VALIDATOR INIT)
            @foreach ($subcategorydatas as $i => $row)
                addValidation({{ $i }});
            @endforeach

            // ADD MORE
            $('.addMore').on('click', function() {
                index++;

                let html = `
        <div class="row subcat-box mt-3 align-items-center g-2">
            <div class="col-md-6">
                <div class="form-input">
                    <input type="text"
                        name="subcategorydata[${index}][text]"
                        class="form-control"
                        placeholder="{{ __('ptw.placeholder_check_point') }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-input">
                    <select name="subcategorydata[${index}][required]"
                        class="form-control select2">
                        <option value="">{{ __('ptw.select_mandatory') }}</option>
                        <option value="1">{{ __('ptw.option_yes') }}</option>
                        <option value="2">{{ __('ptw.option_no') }}</option>
                    </select>
                </div>
            </div>

            <div class="col-md-1 ps-1 d-flex align-items-center">
                <button type="button" class="btn btn-danger delete-subcat">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        </div>
        `;

                $('#subcat-section').append(html);
                $('.select2').select2();
                $('#category').on('change', function() {
                    $('input[name$="[text]"]').each(function() {
                        $(this).valid();
                    });
                });

                addValidation(index);

                $(`input[name="subcategorydata[${index}][text]"]`).on('keyup blur', function() {
                    $(this).valid();
                });
            });

            // DELETE
            $(document).on('click', '.delete-subcat', function() {
                if ($('.subcat-box').length > 1) {
                    $(this).closest('.subcat-box').remove();
                } else {
                    Swal.fire({
                        icon: "{{ __('common.warning') }}",
                        title: "{{ __('ptw.at_least_one_check_point') }}"
                    });
                }
            });

            // VALIDATION RULES
            function addValidation(i) {

                let textField = $(`input[name="subcategorydata[${i}][text]"]`);
                let reqField = $(`select[name="subcategorydata[${i}][required]"]`);
                let idField = $(`input[name="subcategorydata[${i}][id]"]`);

                if (textField.length) {

                    textField.rules("add", {
                        required: true,
                        minlength: 3,
                        maxlength: 200,
                        uniqueCheckpointInForm: true,

                        normalizer: function(value) {
                            return $.trim(value);
                        },

                        remote: {
                            url: "{{ admin_url('ptw/check_point/unique') }}",
                            type: "post",
                            cache: false,
                            data: {
                                _token: "{{ csrf_token() }}",

                                checkpoint: function() {
                                    return $(`input[name="subcategorydata[${i}][text]"]`).val();
                                },

                                category: function() {
                                    return $('#category').val();
                                },

                                id: function() {
                                    return idField.length ? idField.val() : null;
                                }
                            }
                        },

                        messages: {
                            required: "{{ __('ptw.check_point_req') }}d",
                            minlength: "{{ __('common.minchar') }}",
                            maxlength: "{{ __('ptw.max_200_char') }}",
                            uniqueCheckpointInForm: "{{ __('ptw.duplicate_check_point') }}",
                            remote: "{{ __('ptw.check_point_exists') }}"
                        }
                    });

                }

                if (reqField.length) {

                    reqField.rules("add", {
                        required: true,
                        messages: {
                            required: "{{ __('ptw.required_status_req') }}"
                        }
                    });

                }
            }

        });
        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });

        $(document).on('click', '.delete-subcat', function(e) {
            e.preventDefault();

            let row = $(this).closest('.subcat-box');
            let hiddenInput = row.find('input[name$="[id]"]');
            let subcategoryId = hiddenInput.length ? hiddenInput.val() : null;
            let totalRows = $('.subcat-box').length;

            if (totalRows <= 1) {
                Swal.fire({
                    title: "{{ __('ptw.swal_warning') }}",
                    text: "{{ __('ptw.swal_at_least_one_record') }}",
                    icon: "warning",
                    confirmButtonText: "{{ __('common.ok') }}"
                });
                return;
            }

            // If record exists in DB → confirm & ajax delete
            if (subcategoryId) {
                Swal.fire({
                    title: "{{ __('ptw.swal_are_you_sure') }}",
                    text: "{{ __('ptw.swal_delete_check_point') }}",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "{{ __('common.yes') }}",
                    cancelButtonText: "{{ __('common.no') }}"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ admin_url('ptw/check_point/delete_one') }}",
                            type: "POST",
                            headers: {
                                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                            },
                            data: {
                                id: subcategoryId
                            },
                            success: function(response) {
                                row.remove();

                                Swal.fire({
                                    icon: "success",
                                    title: response.msg,
                                    toast: true,
                                    position: "top-end",
                                    timer: 3000,
                                    showConfirmButton: false
                                });
                            }
                        });
                    }
                });
            }
            // New row (not saved yet)
            else {
                row.remove();
            }
        });
    </script>
@endpush
