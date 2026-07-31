@extends('admin.layouts.layout')
@section('title', __('safety_ppe.edit_subcategory'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('safety_ppe.safety_ppe_root') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('common.master') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('safety/ppe/subcat') }}">{{ __('safety_ppe.sub_category_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('safety_ppe.edit_subcategory') }}</li>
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
                                            <h5 class="card-title">{{ __('safety_ppe.edit_subcategory') }}</h5>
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
                                                    <label class="form-label require">{{ __('safety_ppe.category') }}</label>
                                                    <select name="cat_id" id="cat_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('safety_ppe.select_category_opt') }}</option>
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
                                                    {{ __('safety_ppe.sub_category') }}</h5>
                                                <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                    <i class="fa fa-plus-square"></i> {{ __('common.add_more') }}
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
                                                                    placeholder="{{ __('safety_ppe.enter_subcategory') }}">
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
<script type="text/javascript">

$(document).ready(function () {

    /* ================================
       FORM VALIDATION INIT
    ================================== */

    let validator = $('#subcatdata').validate({
        rules: {
            cat_id: {
                required: true
            }
        },
        messages: {
            cat_id: {
                required: "{{ __('safety_ppe.category_required') }}"
            }
        },
        errorElement: 'span',
        errorClass: 'invalid-feedback',
        errorElement: 'span',
         errorPlacement: function (error, element) {
            error.addClass('invalid-feedback');
            
            if (element.hasClass('select2') || element.is('select')) {
                error.insertAfter(element.next('.select2-container'));
            } else {
                error.insertAfter(element);
            }
        },
        highlight: function (element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function (form) {
            form.submit();
        }
    });

    /* ================================
       APPLY VALIDATION TO EXISTING ROWS
    ================================== */

    $('input[name^="sub_cat["]').each(function () {

        let input = $(this);
        let index = input.attr('name').match(/\d+/)[0];
        let hiddenId = $(`input[name="sub_cat_id[${index}]"]`).val();

        addSubcatValidation(input, hiddenId);
    });

    /* ================================
       ADD MORE SUBCATEGORY
    ================================== */

    let id = $('.subcat-box').length;

    $('.addMorcerti').click(function () {

        id++;

        let inputName = `sub_cat[${id}]`;

        let html = `
            <div class="col-md-12 mt-3 subcat-box">
                <div class="d-flex gap-2">
                    <div class="flex-grow-1">
                        <input type="text"
                               name="${inputName}"
                               class="form-control subcat-field"
                               placeholder="{{ __('safety_ppe.enter_subcategory') }}">

                        <input type="hidden" name="sub_cat_id[${id}]">
                    </div>
                     <button type="button" class="btn btn-danger delete-subcat" style="height: 38px;">
                <i class="fa fa-trash"></i>
            </button>
                </div>
            </div>
        `;

        $('#subcat-section').append(html);

        let newInput = $(`input[name="${inputName}"]`);

        addSubcatValidation(newInput, '');
    });

    /* ================================
       DELETE SUBCATEGORY
    ================================== */

    $(document).on('click', '.delete-subcat', function () {

        let total = $('.subcat-box').length;

        if (total <= 1) {
            Swal.fire({
                icon: 'warning',
                title: '{{ __('safety_ppe.at_least_one_subcategory_required') }}'
            });
            return;
        }

        let box = $(this).closest('.subcat-box');
        let subcatId = box.data('id');

        Swal.fire({
            title: '{{ __('common.are_you_sure') }}',
            text: "{{ __('safety_ppe.confirm_delete_subcategory') }}",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '{{ __('common.yes') }}'
        }).then((result) => {

            if (!result.isConfirmed) return;

            if (subcatId) {
                $.ajax({
                    url: "{{ admin_url('safety/subcat/delete') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: { id: subcatId },
                    success: function (response) {

                        if (response.status === 'success') {
                            box.remove();
                        } else {
                            Swal.fire('{{ __('common.error') }}', '{{ __('safety_ppe.unable_to_delete') }}', 'error');
                        }
                    },
                    error: function () {
                        Swal.fire('{{ __('common.error') }}', '{{ __('safety_ppe.server_error_short') }}', 'error');
                    }
                });
            } else {
                box.remove();
            }

        });

    });


    /* ================================
       FUNCTION: ADD VALIDATION RULE
    ================================== */

    function addSubcatValidation(input, hiddenId) {

        input.rules("add", {
            required: true,
            minlength: 3,
            maxlength: 20,
            normalizer: function (value) {
                return $.trim(value);
            },
            remote: {
                url: "{{ admin_url('safety/ppe/subcat/unique') }}",
                type: "post",
                data: {
                    _token: "{{ csrf_token() }}",
                    sub_cat: function () {
                        return input.val();
                    },
                    cat_id: function () {
                        return $('#cat_id').val();
                    },
                    id: function () {
                        return hiddenId ? hiddenId : '';
                    }
                }
            },
            messages: {
                required: "{{ __('safety_ppe.subcategory_required') }}",
                minlength: "{{ __('safety_ppe.min_3_chars_short') }}",
                maxlength: "{{ __('safety_ppe.max_20_chars') }}",
                remote: "{{ __('safety_ppe.subcategory_already_exists_for_category') }}"
            }
        });

    }

});
</script>
@endpush
