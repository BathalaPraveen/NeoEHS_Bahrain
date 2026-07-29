@extends('admin.layouts.layout')
@section('title', __('chemical.add_chem'))
@section('pageurl', admin_url('chemical/chemical'))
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
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('chemical/chemical') }}"
                                    class="">{{ __('chemical.chemical') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('chemical.add_chem') }}</li>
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
                                            <h5 class="card-title">{{ __('chemical.add_chem') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('chemical/chemical') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="card">
                                    <div class="card-body">
                                        <div class="basic-form">
                                            <form method="POST" id="chemical_data" enctype="multipart/form-data"
                                                action="{{ admin_url('chemical/add_chemical/submit') }}">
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
                                                                        {{ $cat->category }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 m-1">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require">{{ __('chemical.subcat') }}</label>
                                                            <select name="subcat_id" id="subcat_id"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('chemical.select_subcat') }}
                                                                </option>
                                                                {{-- @foreach ($category as $cat)
                                                            <option value="{{ encryptId($cat->id) }}">
                                                                {{ $cat->category }}</option>
                                                        @endforeach --}}
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row g-3 border rounded m-1 mt-4 my-1 p-2 pb-4"
                                                        id="equip_section">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style=" color:white; font-size:18px;" id="card-header-box">
                                                            {{ __('chemical.chemicals') }}
                                                            <span class="btn btn-xs btn-success float-end addMorcerti"
                                                                id="">
                                                                <i class="fa fa-plus-square">
                                                                </i>{{ __('common.addmore') }}
                                                            </span>
                                                        </label>
                                                        <div class="col-md-12 mt-3 equip_box">
                                                            <div class="d-flex position-relative gap-2">
                                                                <div class="flex-grow-1">
                                                                    <input type="text" name="chemical[0]"
                                                                        class="form-control subcat-field"
                                                                        placeholder="Enter Chemical">
                                                                </div>
                                                                <button type="button"
                                                                    class="btn btn-danger  delete-chemical"
                                                                    style="height: 100%;">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </div>
                                                            <div class="col-md-4 mt-2">
                                                                <label class="mb-2">{{ __('chemical.chem_img') }}</label>
                                                                <div class="form-group form-input">
                                                                    <div class="fileinput fileinput-new"
                                                                        data-provides="fileinput">
                                                                        <div class="fileinput-preview img-thumbnail"
                                                                            data-trigger="fileinput"
                                                                            style="width: 200px; height: 150px;">
                                                                            <img
                                                                                src="{{ asset('assets/images/photo.png') }}" />
                                                                        </div>
                                                                        <div style="margin-right: 5px;">
                                                                            <span class="btn-file"
                                                                                style="display: inline-block;">
                                                                                <span
                                                                                    class="btn btn-sm btn-primary fileinput-new">{{ __('common.upload_attachment') }}</span>
                                                                                <span
                                                                                    class="btn btn-sm btn-warning fileinput-exists">{{ __('administration.change') }}</span>
                                                                                <input type="file" name="useeafterfix[0]"
                                                                                    class="form-control useeafterfix"
                                                                                    accept="image/*"><br>
                                                                                <span class="text-danger useeafterfix_error"
                                                                                    style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <span class="error fileuploaderror"></span>
                                                                </div><br>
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
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });
        $(document).ready(function() {
            $('#chemical_data').validate({
                rules: {
                    cat_id: {
                        required: true,
                    },
                    subcat_id: {
                        required: true,
                    },
                    'chemical[0]': {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                        remote: {
                            url: "{{ admin_url('chemical/chem/unique') }}",
                            type: "POST",
                            data: {
                                _token: "{{ csrf_token() }}",
                                chemical: function() {
                                    return $('input[name="chemical[0]"]').val();
                                },
                                cat_id: function() {
                                    return $('#cat_id').val();
                                },
                                subcat_id: function() {
                                    return $('#subcat_id').val();
                                }
                            }
                        }
                    }
                },
                messages: {
                    cat_id: {
                        required: "{{ __('chemical.cat_req') }}",
                    },
                    subcat_id: {
                        required: "{{ __('chemical.subcatreq') }}",
                    },
                    'chemical[0]': {
                        required: "{{ __('chemical.chem_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('common.maxchar') }}",
                        uniqueChemical: "{{ __('chemical.duplicate_chem_not_allow') }}",
                        remote: "{{ __('chemical.chem_exists') }}"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
                    } else if (element.parent('.flex-grow-1').length) {
                        element.parent('.flex-grow-1').append(error);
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
                    if ($(form).valid()) {
                        form.submit();
                    }
                    return false;
                }
            });
            $('input[name="useeafterfix[]"]').on('change', function() {
                validateImageFile(this);
            });
            // Add More Subcategories
            var id = 0;
            $('.addMorcerti').click(function() {
                id++;
                let inputGroup = `
                <div class="col-md-12 mt-3 equip_box">
                   <div class="d-flex position-relative gap-2">
                     <div class="flex-grow-1">
                        <input type="text" name="chemical[${id}]" class="form-control subcat-field" placeholder="Enter Chemical">
                     </div>
                        <button type="button" class="btn btn-danger  delete-chemical"
                        style="height: 100%;">
                        <i class="fa fa-trash"></i>
                        </button>
                   </div>
                        <div class="col-md-4 mt-2">
                            <label class="mb-2">{{ __('chemical.chem_img') }}</label>
                            <div class="form-group form-input">
                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                    <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                        <img src="{{ asset('assets/images/photo.png') }}" />
                                    </div>
                                    <div style="margin-right: 5px;">
                                        <span class="btn-file" style="display: inline-block;">
                                            <span class="btn btn-sm btn-primary fileinput-new">{{ __('common.upload_attachment') }}</span>
                                            <span class="btn btn-sm btn-warning fileinput-exists">{{ __('administration.change') }}</span>
                                            <input type="file" name="useeafterfix[${id}]" class="form-control useeafterfix" accept="image/*"><br>
                                            <span class="text-danger useeafterfix_error" style="font-size: 12px;"></span>
                                        </span>
                                    </div>
                                </div>
                                <span class="error fileuploaderror"></span>
                            </div><br>
                        </div>
                    </div>
                </div>
                `;
                $('#equip_section').append(inputGroup);
                $(`input[name="chemical[${id}]"]`).rules("add", {
                    required: true,
                    minlength: 3,
                    maxlength: 100,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    remote: {
                        url: "{{ admin_url('chemical/chem/unique') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            chemical: function() {
                                return $(`input[name="chemical[${id}]"]`).val();
                            },
                            cat_id: function() {
                                return $('#cat_id').val();
                            },
                            subcat_id: function() {
                                return $('#subcat_id').val();
                            }
                        }
                    },
                    messages: {
                        required: "{{ __('chemical.chem_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('common.maxchar') }}",
                        uniqueChemical: "{{ __('chemical.duplicate_chem_not_allow') }}",
                        remote: "{{ __('chemical.chem_exists') }}"
                    }
                });
                $(`input[name="useeafterfix[]"]`).last().on('change', function() {
                    validateImageFile(this);
                });
            });

            function validateImageFile(fileInput) {
                const file = fileInput.files[0];
                const errorSpan = $(fileInput).closest('.form-group').find('.fileuploaderror');
                const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                if (file) {
                    if (!allowedTypes.includes(file.type)) {
                        errorSpan.text(__('chemical.only_img_files_allow')).css({
                            'display': 'block',
                            'margin-top': '5px',
                            'color': '#dc3545',
                            'font-size': '12px'
                        });
                        fileInput.value = '';
                    } else {
                        errorSpan.text('').css('display', 'none');
                    }
                } else {
                    errorSpan.text('').css('display', 'none');
                }
            }
            $(document).on('click', '.delete-chemical', function() {
                if ($('.equip_box').length <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: "{{ __('chemical.atleast_one_chem') }}",
                        confirmButtonText: 'OK'
                    });
                } else {
                    $(this).closest('.equip_box').remove();
                }
            });
        });
        $(document).ready(function() {
            $(document).on('change', '#cat_id', function() {
                var catId = ($(this).val());
                $.ajax({
                    type: 'GET',
                    url: "{{ admin_url('chemical/chemical/getsub') }}",
                    data: {
                        catId: catId
                    },
                    success: function(data) {
                        $('#subcat_id').empty();
                        $('#subcat_id').append(
                            '<option value="">{{ __('chemical.select_subcat') }}</option>');
                        $.each(data, function(index, item) {
                            $('#subcat_id').append($('<option>', {
                                value: item.id,
                                text: item.subcategory
                            }));
                        });
                    }
                });
            });
        });
    </script>
@endpush
