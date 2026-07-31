@extends('admin.layouts.layout')
@section('title', __('safety_ppe.edit_equipment'))
@section('pageurl', admin_url('safety/ppe/equipment'))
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
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('safety/ppe/equipment') }}">{{ __('safety_ppe.equipment_list_breadcrumb') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('safety_ppe.edit_equipment') }}</li>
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
                                            <h5 class="card-title">{{ __('safety_ppe.edit_equipment') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('safety/ppe/equipment') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form method="POST" id="equipment_data" enctype="multipart/form-data"
                                    action="{{ admin_url('safety/ppe/equipment/update') }}">
                                    @csrf
                                    <div class="row m-2">
                                        <div class="col-md-4 m-1">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('safety_ppe.category') }}</label>
                                                <select name="cat_id" id="cat_id" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('safety_ppe.select_category_opt') }}</option>
                                                    @foreach ($category as $cat)
                                                        <option value="{{ encryptId($cat->id) }}"
                                                            {{ encryptId($cat->id) == encryptId($selecetedcat) ? 'selected' : '' }}>
                                                            {{ $cat->category }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4 m-1">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('safety_ppe.sub_category') }}</label>
                                                <select name="subcat_id" id="subcat_id" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('safety_ppe.select_subcategory_opt') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4" id="equip_section">
                                            <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2"
                                                id="card-header-box">

                                                <h5>{{ __('safety_ppe.equipments_title') }}</h5>
                                                <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                    <i class="fa fa-plus-square"></i> {{ __('common.add_more') }}
                                                </span>
                                            </div>
                                            @foreach ($equipments as $index => $equipment)
                                                <div class="col-md-12 mt-3 border rounded p-3 equip-box"
                                                    data-id="{{ $equipment->id }}">
                                                    <div class="d-flex position-relative gap-2">
                                                        <div class="flex-grow-1">
                                                            <input type="text" name="equipment[{{ $index }}]"
                                                                class="form-control equipment-filed"
                                                                value="{{ $equipment->equipment }}"
                                                                placeholder="{{ __('safety_ppe.enter_equipment') }}">
                                                        </div>
                                                        <button type="button" class="btn btn-danger delete-equipment"
                                                            style="height: 100%;">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                        <input type="hidden" name="equip_id[{{ $index }}]"
                                                            value="{{ $equipment->id }}">
                                                    </div>
                                                    <div class="col-md-4 mt-2">
                                                        <label class="mb-2">{{ __('safety_ppe.equipment_image_label') }}</label>
                                                        <div class="form-group form-input">
                                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                                <div class="fileinput-preview img-thumbnail"
                                                                    data-trigger="fileinput"
                                                                    style="width: 200px; height: 150px;">
                                                                    <img src="{{ $equipment->equipment_filepath ? asset('/' . $equipment->equipment_filepath) : asset('assets/images/photo.png') }}"
                                                                        alt="{{ __('safety_ppe.equipment_image_label') }}" />
                                                                </div>
                                                                <div style="margin-right: 5px;">
                                                                    <span class="btn-file d-block">
                                                                        <span
                                                                            class="btn btn-sm btn-primary fileinput-new">{{ __('common.upload_attachment') }}</span>
                                                                        <span
                                                                            class="btn btn-sm btn-warning fileinput-exists">{{ __('common.change_img') }}</span>
                                                                        <input type="file"
                                                                            name="useeafterfix[{{ $index }}]"
                                                                            class="form-control useeafterfix"
                                                                            accept="image/jpeg, image/png, image/jpg, image/gif">
                                                                        <span class="text-danger useeafterfix_error"
                                                                            style="font-size: 12px;"></span>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <span class="error fileuploaderror"></span>
                                                        </div>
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
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });
        // ===== SAME FORM DUPLICATE CHECK =====
        $.validator.addMethod("uniqueEquipmentInForm", function(value, element) {

            let count = 0;
            let currentVal = value.trim().toLowerCase();

            $('input[name^="equipment["]').each(function() {
                if ($(this).val().trim().toLowerCase() === currentVal) {
                    count++;
                }
            });

            return count <= 1;

        }, "{{ __('safety_ppe.duplicate_equipment_in_form') }}");
        $(document).ready(function() {
            $(document).on('submit', '#equipment_data', function(e) {
                e.preventDefault();
            });
            $('#equipment_data').validate({
                rules: {
                    cat_id: {
                        required: true
                    },
                    subcat_id: {
                        required: true
                    }
                },
                messages: {
                    cat_id: {
                        required: "{{ __('safety_ppe.category_required') }}"
                    },
                    subcat_id: {
                        required: "{{ __('safety_ppe.subcategory_required') }}"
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


            // ===== APPLY RULES TO ALL EXISTING EQUIPMENTS =====
            $('input[name^="equipment["]').each(function() {

                let input = $(this);
                let index = input.attr('name').match(/\d+/)[0];
                let hiddenId = $(`input[name="equip_id[${index}]"]`).val();

                input.rules("add", {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                    uniqueEquipmentInForm: true,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    remote: {
                        url: "{{ admin_url('safety/ppe/equipment/unique') }}",
                        type: "post",
                        cache: false,
                        data: {
                            _token: "{{ csrf_token() }}",
                            equipment: function() {
                                return input.val();
                            },
                            cat_id: function() {
                                return $('#cat_id').val();
                            },
                            subcat_id: function() {
                                return $('#subcat_id').val();
                            },
                            id: function() {
                                return hiddenId ? hiddenId : '';
                            }
                        }
                    },
                    messages: {
                        required: "{{ __('safety_ppe.equipment_required') }}",
                        minlength: "{{ __('safety_ppe.min_3_chars_short') }}",
                        maxlength: "{{ __('safety_ppe.max_20_chars') }}",
                        uniqueEquipmentInForm: "{{ __('safety_ppe.duplicate_equipment_in_form') }}",
                        remote: "{{ __('safety_ppe.equipment_already_exists_for_subcategory') }}"
                    }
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
                        errorSpan.text('{{ __('safety_ppe.image_file_type_error_alt') }}')
                            .css({
                                'display': 'block',
                                'margin-top': '5px',
                                'color': '#dc3545',
                                'font-size': '12px'
                            })
                            .addClass('text-danger');

                        $(input).val('');
                        const previewContainer = $(input).closest('.fileinput');
                        previewContainer.find('.fileinput-preview img')
                            .attr('src', "{{ asset('public/assets/images/photo.png') }}");
                        previewContainer.addClass('fileinput-new').removeClass('fileinput-exists');
                    }
                }
            }

            let id = 0;

            $('input[name^="equipment["]').each(function() {
                let match = $(this).attr('name').match(/\d+/);
                if (match) {
                    id = Math.max(id, parseInt(match[0]));
                }
            });
            $('.addMorcerti').click(function() {
                id++;
                let inputGroup = `
                <div class="col-md-12 mt-3 equip-box">
                    <div class="d-flex position-relative gap-2">
                         <div class="flex-grow-1">
                        <input type="text" name="equipment[${id}]" class="form-control equipment-field" placeholder="{{ __('safety_ppe.enter_equipment') }}">
                      <input type="hidden" name="equip_id[${id}]">
                        </div>
                           <button type="button" class="btn btn-danger delete-equipment" style="height: 100%;">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                        <div class="col-md-4 mt-2">
                            <label class="mb-2">{{ __('safety_ppe.equipment_image_label') }}</label>
                            <div class="form-group form-input">
                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                    <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                        <img src="{{ asset('assets/images/photo.png') }}" />
                                    </div>
                                    <div style="margin-right: 5px;">
                                        <span class="btn-file" style="display: inline-block;">
                                            <span class="btn btn-sm btn-primary fileinput-new">{{ __('common.upload_attachment') }}</span>
                                            <span class="btn btn-sm btn-warning fileinput-exists">{{ __('common.change_img') }}</span>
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
                $('#equip_section').append(inputGroup);
                let newInput = $(`input[name="equipment[${id}]"]`);

                newInput.rules("add", {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                    uniqueEquipmentInForm: true,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    remote: {
                        url: "{{ admin_url('safety/ppe/equipment/unique') }}",
                        type: "post",
                        cache: false,
                        data: {
                            _token: "{{ csrf_token() }}",
                            equipment: function() {
                                return newInput.val();
                            },
                            cat_id: function() {
                                return $('#cat_id').val();
                            },
                            subcat_id: function() {
                                return $('#subcat_id').val();
                            },
                            id: function() {
                                return '';
                            }
                        }
                    },
                    messages: {
                        required: "{{ __('safety_ppe.equipment_required') }}",
                        minlength: "{{ __('safety_ppe.min_3_chars_short') }}",
                        maxlength: "{{ __('safety_ppe.max_20_chars') }}",
                        uniqueEquipmentInForm: "{{ __('safety_ppe.duplicate_equipment_in_form') }}",
                        remote: "{{ __('safety_ppe.equipment_already_exists_for_subcategory') }}"
                    }
                });
                $('#equip_section').find('.useeafterfix').last().on('change', function() {
                    validateFileInput(this);
                });
            });
            $(document).on('click', '.delete-equipment', function() {
                let equipBoxes = $('.equip-box');
                if (equipBoxes.length > 1) {
                    let box = $(this).closest('.equip-box');
                    let equipId = box.data('id');
                    Swal.fire({
                        title: '{{ __('common.are_you_sure') }}',
                        text: "{{ __('safety_ppe.confirm_delete_equipment') }}",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: '{{ __('common.yes') }}'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (equipId) {
                                $.ajax({
                                    url: "{{ admin_url('safety/equipment/delete') }}",
                                    type: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                            'content')
                                    },
                                    data: {
                                        id: equipId
                                    },
                                    success: function(response) {
                                        if (response.status === 'success') {
                                            box.remove();
                                        } else {
                                            Swal.fire('{{ __('common.error') }}',
                                                '{{ __('safety_ppe.unable_to_delete_equipment') }}',
                                                'error');
                                        }
                                    },
                                    error: function() {
                                        Swal.fire('{{ __('common.error') }}', '{{ __('safety_ppe.server_error_short') }}',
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
                        title: '{{ __('safety_ppe.warning_title') }}',
                        text: '{{ __('safety_ppe.at_least_one_equipment_required_dot') }}',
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
                url: "{{ admin_url('safety/ppe/equipment/getsub') }}",
                data: {
                    catId: catId
                },
                success: function(data) {
                    var subcatId = '{{ $selecetedsubcat }}';
                    $('#subcat_id').empty();
                    $('#subcat_id').append('<option value="">{{ __('safety_ppe.select_subcategory_opt') }}</option>');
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
