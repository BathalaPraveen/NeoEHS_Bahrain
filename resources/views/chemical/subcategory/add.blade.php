@extends('admin.layouts.layout')
@section('title', __('chemical.add_subcat'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('chemical.chem_mang') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('chemical/subcat') }}"
                                    class="">{{ __('chemical.subcat') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('chemical.add_subcat') }}</li>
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
                                            <h5 class="card-title">{{ __('chemical.add_subcat') }}</h5>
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
                                                action="{{ admin_url('chemical/add_subcat/submit') }}">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-md-4 m-1">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require">{{ __('chemical.cat') }}</label>
                                                            <select name="cat_id" id="cat_id"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('chemical.select_cat') }}
                                                                </option>
                                                                @foreach ($category as $cat)
                                                                    <option value="{{ encryptId($cat->id) }}">
                                                                        {{ $cat->category }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row g-3 border rounded m-1 mt-4 my-1 p-2 pb-4"
                                                        id="subcat-section">
                                                        <label for="" class="fw-bold p-2"
                                                            style="background-color:#262b66; color:white; font-size:18px;"
                                                            id="card-header-box">
                                                            {{ __('chemical.subcat') }}
                                                            <span class="btn btn-xs btn-success float-end addMorcerti"
                                                                id="">
                                                                <i class="fa fa-plus-square">
                                                                </i>{{ __('common.addmore') }}
                                                            </span>
                                                        </label>
                                                        <div class="col-md-12 subcat-box">
                                                            <div class="d-flex position-relative gap-2">
                                                                <div class="flex-grow-1">
                                                                    <input type="text" name="sub_cat[1]"
                                                                        class="form-control subcat-field"
                                                                        placeholder="Enter SubCategory">
                                                                </div>
                                                                <button type="button" class="btn btn-danger delete-subcat"
                                                                    style="height: 100%;">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </div>
                                                        </div>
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
        $(document).ready(function() {
            var id = 1;
            $('#subcatdata').validate({
                ignore: [],
                rules: {
                    cat_id: {
                        required: true
                    },
                    'sub_cat[1]': {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                        remote: {
                            url: "{{ admin_url('chemical/subcat/unique') }}",
                            type: "post",
                            data: {
                                _token: "{{ csrf_token() }}",
                                sub_cat: function() {
                                    return $('input[name="sub_cat[1]"]').val();
                                },
                                cat_id: function() {
                                    return $('#cat_id').val();
                                }
                            }
                        }
                    }
                },
                messages: {
                    cat_id: {
                        required: "{{ __('chemical.cat_req') }}"
                    },
                    'sub_cat[1]': {
                        required: "{{ __('chemical.subcatreq') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('common.maxchar') }}",
                        remote: "{{ __('chemical.subcat_already_exists') }}"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.hasClass("select2-hidden-accessible")) {
                        element.next('.select2-container').after(error);
                    } else {
                        element.after(error);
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
            $('.addMorcerti').click(function() {
                id++;
                let inputName = `sub_cat[${id}]`;
                let html = `
        <div class="col-md-12 mt-3 subcat-box">
            <div class="d-flex gap-2">
                <div class="flex-grow-1">
                    <input type="text" name="${inputName}" class="form-control subcat-field" placeholder="{{ __('chemical.enter_subcat') }}">
                </div>
                <button type="button" class="btn btn-danger delete-subcat">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        </div>
        `;
                $('#subcat-section').append(html);
                // ADD VALIDATION TO NEW FIELD
                $(`input[name="${inputName}"]`).rules("add", {
                    required: true,
                    minlength: 3,
                    maxlength: 100,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    remote: {
                        url: "{{ admin_url('chemical/subcat/unique') }}",
                        type: "post",
                        data: {
                            _token: "{{ csrf_token() }}",
                            sub_cat: function() {
                                return $(`input[name="${inputName}"]`).val();
                            },
                            cat_id: function() {
                                return $('#cat_id').val();
                            }
                        }
                    },
                    messages: {
                        required: "{{ __('chemical.subcatreq') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('common.maxchar') }}",
                        remote: "{{ __('chemical.subcat_already_exists') }}"
                    }
                });
            });
            $(document).on('click', '.delete-subcat', function() {
                if ($('.subcat-box').length > 1) {
                    $(this).closest('.subcat-box').remove();
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: "{{ __('chemical.atleast_one_subcat') }}",
                        confirmButtonText: 'OK'
                    });
                }
            });
        });
    </script>
@endpush
