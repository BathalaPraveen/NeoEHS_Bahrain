@extends('admin.layouts.layout')
@section('title', __('chemical.edit_chem'))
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
                            <li class="breadcrumb-item active" aria-current="page">{{ __('chemical.edit_chem') }}</li>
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
                                            <h5 class="card-title">{{ __('chemical.edit_chem') }}</h5>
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
                                                action="{{ admin_url('chemical/chemical/update') }}">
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
                                                                    <option
                                                                        value="{{ encryptId($cat->id) }}"{{ encryptId($cat->id) == encryptId($selecetedcat) ? 'selected' : '' }}>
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
                                                                <option value="">1{{ __('chemical.select_subcat') }}
                                                                </option>
                                                                {{-- @foreach ($category as $cat)
                                                            <option value="{{ encryptId($cat->id) }}">
                                                                {{ $cat->category }}</option>
                                                        @endforeach --}}
                                                            </select>
                                                        </div>
                                                    </div>
                                                    @php
                                                        // dd($chemical);
                                                    @endphp
                                                    <div class="row g-3 border rounded m-1 mt-4 my-1 p-2 pb-4"
                                                        id="chem_section">
                                                        <label class="fw-bold p-2"
                                                            style="background-color:#262b66; color:white; font-size:18px;"
                                                            id="card-header-box">
                                                            {{ __('chemical.chemicals') }}
                                                            <span class="btn btn-xs btn-success float-end addMorcerti">
                                                                <i class="fa fa-plus-square">
                                                                </i>{{ __('common.addmore') }}
                                                            </span>
                                                        </label>
                                                        @foreach ($chemicals as $index => $chemical)
                                                            <div class="col-md-12 mt-3 border rounded p-3 chem-box"
                                                                data-id="{{ $chemical->id }}">
                                                                <div class="d-flex position-relative gap-2">
                                                                    <div class="flex-grow-1">
                                                                        <input type="text"
                                                                            name="chemical[{{ $index }}]"
                                                                            class="form-control chemical-filed"
                                                                            value="{{ $chemical->chemical }}"
                                                                            placeholder="Enter Chemical">
                                                                    </div>
                                                                    <button type="button"
                                                                        class="btn btn-danger  delete-chemical"
                                                                        style="height: 100%;">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                    <input type="hidden"
                                                                        name="chem_id[{{ $index }}]"
                                                                        value="{{ $chemical->id }}">
                                                                </div>
                                                                <div class="col-md-4 mt-2">
                                                                    <label
                                                                        class="mb-2">{{ __('chemical.chem_img') }}</label>
                                                                    <div class="form-group form-input">
                                                                        <div class="fileinput fileinput-new"
                                                                            data-provides="fileinput">
                                                                            <div class="fileinput-preview img-thumbnail"
                                                                                data-trigger="fileinput"
                                                                                style="width: 200px; height: 150px;">
                                                                                <img src="{{ $chemical->chemical_filepath ? asset($chemical->chemical_filepath) : asset('assets/images/photo.png') }}"
                                                                                    alt="{{ __('chemical.chem_img') }}" />
                                                                            </div>
                                                                            <div style="margin-right: 5px;">
                                                                                <span class="btn-file d-block">
                                                                                    <span
                                                                                        class="btn btn-sm btn-primary fileinput-new">{{ __('common.upload_attachment') }}</span>
                                                                                    <span
                                                                                        class="btn btn-sm btn-warning fileinput-exists">{{ __('administration.change') }}</span>
                                                                                    <input type="file"
                                                                                        name="useeafterfix[{{ $index }}]"
                                                                                        class="form-control useeafterfix"
                                                                                        accept="image/jpeg, image/png, image/jpg, image/gif">
                                                                                    <span
                                                                                        class="text-danger useeafterfix_error"
                                                                                        style="font-size: 12px;"></span>
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                        <span class="error fileuploaderror"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                        @php
                                                            $lastIndex = count($chemicals);
                                                        @endphp
                                                        <input type="hidden" id="lastEquipIndex"
                                                            value="{{ $lastIndex }}">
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
            $(document).on('submit', '#chemical_data', function(e) {
                e.preventDefault();
            });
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
                                },
                                chem_id: function() {
                                    return $('input[name="chem_id[0]"]').val();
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
            $(document).ready(function() {
                $('input[name^="chemical["]').each(function() {
                    $(this).rules("add", {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        messages: {
                            required: "{{ __('chemical.chem_req') }}",
                            minlength: "{{ __('common.minchar') }}",
                            maxlength: "{{ __('common.maxchar') }}",
                        }
                    });
                });
            });
            $(document).ready(function() {
                $('.useeafterfix').each(function() {
                    $(this).on('change', function() {
                        validateFileInput(this);
                    });
                    if ($(this).val()) {
                        validateFileInput(this);
                    }
                });
                $(document).on('change', '.useeafterfix', function() {
                    validateFileInput(this);
                });
            });

            function validateFileInput(input) {
                const file = input.files[0];
                const container = $(input).closest('.form-group');
                const errorSpan = container.find('.fileuploaderror');
                const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', ];
                errorSpan.text('').removeClass('text-danger').hide();
                if (file) {
                    if (!allowedTypes.includes(file.type)) {
                        errorSpan.text(__('chemical.only_img_files_allow'))
                            .css({
                                'display': 'block',
                                'margin-top': '5px',
                                'color': '#dc3545',
                                'font-size': '12px'
                            })
                            .addClass('text-danger');
                        $(input).val('');
                        // Reset the file preview if needed
                        const previewContainer = $(input).closest('.fileinput');
                        previewContainer.find('.fileinput-preview img')
                            .attr('src', "{{ asset('assets/images/photo.png') }}");
                        previewContainer.addClass('fileinput-new').removeClass('fileinput-exists');
                    }
                }
            }
            let id = parseInt($('#lastEquipIndex').val()) || 0;
            $('.addMorcerti').click(function() {
                id++;
                let inputGroup = `
                <div class="col-md-12 mt-3 chem-box">
                   <div class="d-flex position-relative gap-2">
                     <div class="flex-grow-1">
                      <input type="text" name="chemical[${id}]" class="form-control chemical-field" placeholder="Enter Chemical">
                      <input type="hidden" name="chem_id[${id}]">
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
                                            <input type="file" name="useeafterfix[${id}]" class="form-control useeafterfix" accept="image/*,"><br>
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
                $('#chem_section').append(inputGroup);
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
                            },
                            chem_id: function() {
                                return $(`input[name="chem_id[${id}]"]`).val();
                            }
                        }
                    },
                    messages: {
                        required: "{{ __('chemical.chem_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('common.maxchar') }}",
                        remote: "{{ __('chemical.chem_exists') }}"
                    }
                });
                $('#chem_section').find('.useeafterfix').last().on('change', function() {
                    validateFileInput(this);
                });
            });
            $(document).on('click', '.delete-chemical', function() {
                let chemicalBoxes = $('.chem-box');
                if (chemicalBoxes.length > 1) {
                    let box = $(this).closest('.chem-box');
                    let chemicalId = box.data('id');
                    Swal.fire({
                        title: "{{ __('common.are_you_sure') }}",
                        text: "{{ __('chemical.delete_chem') }}",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: "{{ __('common.yes_delete') }}"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (chemicalId) {
                                $.ajax({
                                    url: "{{ admin_url('chemical/update_delete') }}",
                                    type: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                            'content')
                                    },
                                    data: {
                                        id: chemicalId
                                    },
                                    success: function(response) {
                                        if (response.status === 'success') {
                                            box.remove();
                                            renumberInputs
                                                ();
                                        } else {
                                            Swal.fire('Error',
                                                'Unable to delete Chemical.',
                                                'error');
                                        }
                                    },
                                    error: function() {
                                        Swal.fire('Error', 'Server error occurred.',
                                            'error');
                                    }
                                });
                            } else {
                                box.remove();
                                renumberInputs();
                            }
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning',
                        text: "{{ __('chemical.atleast_one_chem') }}",
                        confirmButtonColor: '#d33'
                    });
                }
            });
        });
        $(document).ready(function() {
            $(document).on('change', '#cat_id', function() {
                var catId = $(this).val();
                getsubdata(catId)
            });
            var catId = '{{ encryptId($selecetedcat) }}';
            if (catId != "") {
                getsubdata(catId);
            }
        });

        function getsubdata(catId) {
            $.ajax({
                type: 'GET',
                url: "{{ admin_url('chemical/chemical/getsub') }}",
                data: {
                    catId: catId
                },
                success: function(data) {
                    var subcatId = '{{ $selecetedsubcat }}';
                    $('#subcat_id').empty();
                    $('#subcat_id').append('<option value="">{{ __('chemical.select_subcat') }}</option>');
                    $.each(data, function(index, item) {
                        var selected = (item.id == subcatId) ? 'selected' : '';
                        $('#subcat_id').append(
                            '<option value="' + item.id + '" ' + selected + '>' + item
                            .subcategory +
                            '</option>'
                        );
                    });
                }
            });
        }
    </script>
@endpush
