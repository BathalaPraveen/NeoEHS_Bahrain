@extends('admin.layouts.layout')
@section('title', 'Edit Subcategory')
@section('pageurl', admin_url('chemical/subcat'))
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
                            <li class="breadcrumb-item" aria-current="page">Chemical Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('chemical/subcat') }}"
                                    class="">SubCategory</a></li>
                            <li class="breadcrumb-item active" aria-current="page">SubCategory Edit</li>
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
                                            <h5 class="card-title">Add SubCategory</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('chemical/subcat') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="card">
                                    <div class="card-body">
                                        <div class="basic-form">
                                            <form method="POST" id="subcatdata"
                                                action="{{ admin_url('chemical/subcat/update') }}">
                                                @csrf
                                                <div class="row">

                                                    <div class="col-md-4 m-1">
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
                                                    <div class="row g-3 border rounded m-1 mt-4 my-1 p-2 pb-4"
                                                        id="subcat-section">
                                                        <label for="" class="fw-bold p-2"
                                                            style="background-color:#262b66; color:white; font-size:18px;"
                                                            id="card-header-box">
                                                            Sub Category
                                                            <span class="btn btn-xs btn-success float-end addMorcerti"
                                                                id="">
                                                                <i class="fa fa-plus-square"> </i> Add More
                                                            </span>
                                                        </label>
                                                        @php $count = 1; @endphp
                                                        @foreach ($subcategory as $sub)
                                                            <div class="col-md-12 mt-3 subcat-box"
                                                                data-id="{{ $sub->id }}">
                                                                <div class="d-flex gap-2">
                                                                    <div class="flex-grow-1">
                                                                        <input type="text"
                                                                            name="sub_cat[{{ $count }}]"
                                                                            class="form-control subcat-field"
                                                                            value="{{ $sub->subcategory }}"
                                                                            placeholder="Enter SubCategory">
                                                                        <input type="hidden"
                                                                            name="sub_cat_id[{{ $count }}]"
                                                                            value="{{ $sub->id }}">
                                                                    </div>
                                                                    <button type="button"
                                                                        class="btn btn-danger delete-subcat"
                                                                        style="height: 100%;">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            @php $count++; @endphp
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="submit-button" style="text-align: center;">
                                                    <x-button-submit class="submit"></x-button-submit>
                                                    <x-button-reset class=""></x-button-reset>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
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

$(function () {

    var form = $('#subcatdata');

    /*
    ============================
    FORM VALIDATION
    ============================
    */

    var validator = form.validate({

        ignore: [],

        rules: {
            cat_id: {
                required: true
            }
        },

        messages: {
            cat_id: {
                required: "Category is required"
            }
        },

        errorElement: 'span',

        errorPlacement: function (error, element) {

            error.addClass('invalid-feedback');

            if (element.hasClass("select2-hidden-accessible")) {
                element.next('.select2-container').after(error);
            } else {
                element.after(error);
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


    /*
    ============================
    SUBCATEGORY VALIDATION
    ============================
    */

    function addValidation(input) {

        input.rules("add", {

            required: true,
            minlength: 3,
            maxlength: 20,

            normalizer: function (value) {
                return $.trim(value);
            },

            remote: {
                url: "{{ admin_url('chemical/subcat/unique') }}",
                type: "POST",
                data: {

                    _token: "{{ csrf_token() }}",

                    sub_cat: function () {
                        return $.trim(input.val());
                    },

                    cat_id: function () {
                        return $('#cat_id').val();
                    },

                    id: function () {
                        return input.closest('.subcat-box')
                                    .find('input[type="hidden"]').val();
                    }

                }
            },

            messages: {
                required: "SubCategory is required",
                minlength: "Minimum 3 characters",
                maxlength: "Maximum 20 characters",
                remote: "SubCategory already exists for selected category"
            }

        });

    }


    /*
    ============================
    APPLY VALIDATION TO EXISTING
    ============================
    */

    $('input[name^="sub_cat["]').each(function () {
        addValidation($(this));
    });


    /*
    ============================
    CATEGORY CHANGE VALIDATION
    ============================
    */

    $('#cat_id').change(function () {
        $('input[name^="sub_cat"]').valid();
    });


    /*
    ============================
    ADD MORE SUBCATEGORY
    ============================
    */

    var id = $('.subcat-box').length;

    $('.addMorcerti').on('click', function () {

        id++;

        var html = `
        <div class="col-md-12 mt-3 subcat-box">
            <div class="d-flex gap-2">
                <div class="flex-grow-1">

                    <input type="text"
                           name="sub_cat[${id}]"
                           class="form-control subcat-field"
                           placeholder="Enter SubCategory">

                    <input type="hidden" name="sub_cat_id[${id}]">

                </div>

                <button type="button" class="btn btn-danger delete-subcat">
                    <i class="fa fa-trash"></i>
                </button>

            </div>
        </div>
        `;

        $('#subcat-section').append(html);

        addValidation($(`input[name="sub_cat[${id}]"]`));

    });


    /*
    ============================
    DELETE SUBCATEGORY
    ============================
    */

    $(document).on('click', '.delete-subcat', function () {

        if ($('.subcat-box').length <= 1) {

            Swal.fire({
                icon: 'warning',
                title: 'At least one SubCategory is required'
            });

            return;

        }

        var box = $(this).closest('.subcat-box');
        var chemicalId = box.data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to delete this SubCategory?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {

            if (result.isConfirmed) {

                if (chemicalId) {

                    $.ajax({

                        url: "{{ admin_url('chemical/subcat/deletee') }}",
                        type: "POST",

                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },

                        data: { id: chemicalId },

                        success: function (response) {

                            if (response.status === 'success') {

                                box.remove();
                                renumber();

                            } else {

                                Swal.fire('Error', 'Delete failed', 'error');

                            }

                        }

                    });

                } else {

                    box.remove();
                    renumber();

                }

            }

        });

    });


    /*
    ============================
    RENUMBER INPUTS
    ============================
    */

    function renumber() {

        $('.subcat-box').each(function (index) {

            var newIndex = index + 1;

            $(this).find('input[type="text"]')
                   .attr('name', `sub_cat[${newIndex}]`);

            $(this).find('input[type="hidden"]')
                   .attr('name', `sub_cat_id[${newIndex}]`);

        });

        id = $('.subcat-box').length;

    }

});
</script>
@endpush