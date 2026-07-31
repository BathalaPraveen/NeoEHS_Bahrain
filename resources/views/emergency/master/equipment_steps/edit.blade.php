@extends('admin.layouts.layout')
@section('title', __('emergency.edit_usg_equ'))
@section('pageurl', admin_url('emergency/steps_equipment'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('emergency.emg_manag') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('common.master') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="{{ admin_url('emergency/steps_equipment') }}">{{ __('emergency.usg_equ_list') }}</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('emergency.edit_usg_equ') }}</li>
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
                                            <h5 class="card-title">{{ __('emergency.edit_usg_equ') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('emergency/steps_equipment') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="useequdata" novalidate method="POST"
                                    action="{{ admin_url('emergency/steps_equipment/update') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div class="row m-2">
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('emergency.equ_typ') }}</label>
                                                <select name="equipment_type" id="equipment_type"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">{{ __('emergency.select_equ_typ') }}</option>
                                                    @foreach ($equipment_type as $equ)
                                                        <option
                                                            value="{{ encryptId($equ->id) }}"{{ encryptId($equ->id) == encryptId($selected_id) ? 'selected' : '' }}>
                                                            {{ $equ->equipment_type }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4" id="equ-section">
                                            <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2"
                                                id="card-header-box">

                                                <h5>{{ __('emergency.step_usg_equ') }}</h5>
                                                <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                    <i class="fa fa-plus-square"></i> {{ __('common.add_more') }}
                                                </span>
                                            </div>
                                            @php $count = 1; @endphp
                                            @foreach ($equipment_steps as $steps)
                                                <div class="col-md-12 mt-3 equ-box" data-id="{{ $steps->id }}">
                                                    <div class="d-flex gap-2">
                                                        <div class="flex-grow-1">
                                                            <input type="text"
                                                                name="equipment_steps[{{ $count }}]"
                                                                class="form-control equ-field"
                                                                value="{{ $steps->equipment_steps }}"
                                                                placeholder="{{ __('emergency.enter_usg_equ') }}">
                                                            <input type="hidden"
                                                                name="equipment_steps_id[{{ $count }}]"
                                                                value="{{ $steps->id }}">
                                                        </div>
                                                        <button type="button" class="btn btn-danger delete-equ"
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
        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });
        $.validator.addMethod("uniqueEquipmentInForm", function(value, element) {

            let currentVal = value.trim().toLowerCase();
            let isDuplicate = false;

            $('input[name^="equipment_steps["]').not(element).each(function() {
                if ($(this).val().trim().toLowerCase() === currentVal) {
                    isDuplicate = true;
                    return false;
                }
            });

            return !isDuplicate;

        }, "{{ __('emergency.duplicate_usg_equ') }}");
        $(document).ready(function() {
            let validator = $('#useequdata').validate({
                rules: {
                    equipment_type: {
                        required: true
                    }
                },
                messages: {
                    equipment_type: {
                        required: "{{ __('emergency.equ_typ_req') }}"
                    }
                },
                errorElement: 'span',
                errorClass: 'invalid-feedback',
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');

                    if (element.hasClass('select2') || element.is('select')) {
                        error.insertAfter(element.next('.select2-container'));
                    } else {
                        error.insertAfter(element);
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

            $('input[name^="equipment_steps["]').each(function() {

                let input = $(this);
                let index = input.attr('name').match(/\d+/)[0];
                let hiddenId = $(`input[name="equipment_steps_id[${index}]"]`).val();

                addEquValidation(input, hiddenId);
            });


            let id = $('.equ-box').length;

            $('.addMorcerti').click(function() {

                id++;

                let inputName = `equipment_steps[${id}]`;

                let html = `
                    <div class="col-md-12 mt-3 equ-box">
                        <div class="d-flex gap-2">
                            <div class="flex-grow-1">
                                <input type="text"
                                    name="${inputName}"
                                    class="form-control equ-field"
                                    placeholder="{{ __('emergency.enter_usg_equ') }}">

                                <input type="hidden" name="equipment_steps_id[${id}]">
                            </div>
                            <button type="button" class="btn btn-danger delete-equ" style="height: 38px;">
                        <i class="fa fa-trash"></i>
                    </button>
                        </div>
                    </div>
                `;

                $('#equ-section').append(html);

                let newInput = $(`input[name="${inputName}"]`);

                addEquValidation(newInput, '');
            });

            $(document).on('click', '.delete-equ', function() {
                let total = $('.equ-box').length;
                if (total <= 1) {
                    Swal.fire({
                        icon: "{{ __('common.warning') }}",
                        title: "{{ __('emergency.atleast_one_usg_equ') }}"
                    });
                    return;
                }
                let box = $(this).closest('.equ-box');
                let usequId = box.data('id');
                Swal.fire({
                    title: "{{ __('common.are_you_sure') }}",
                    text: "{{ __('emergency.delete_usg_equ') }}",
                    icon: "{{ __('common.warning') }}",
                    showCancelButton: true,
                    confirmButtonText: "{{ __('common.yes') }}"
                }).then((result) => {
                    if (!result.isConfirmed) return;
                    if (usequId) {
                        $.ajax({
                            url: "{{ admin_url('emergency/steps_equipment/delete') }}",
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                id: usequId
                            },
                            success: function(response) {
                                if (response.status === 'success') {
                                    box.remove();
                                } else {
                                    Swal.fire('Error', 'Unable to delete.', 'error');
                                }
                            },
                            error: function() {
                                Swal.fire('Error', 'Server error.', 'error');
                            }
                        });
                    } else {
                        box.remove();
                    }

                });

            });

            function addEquValidation(input, hiddenId) {

                input.rules("add", {
                    required: true,
                    minlength: 3,
                    maxlength: 100,
                    uniqueEquipmentInForm: true,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    remote: {
                        url: "{{ admin_url('emergency/steps_equipment/unique') }}",
                        type: "post",
                        data: {
                            _token: "{{ csrf_token() }}",
                            equipment_steps: function() {
                                return input.val();
                            },
                            equipment_type: function() {
                                return $('#equipment_type').val();
                            },
                            id: function() {
                                return hiddenId ? hiddenId : '';
                            }
                        }
                    },
                    messages: {
                        required: "{{ __('emergency.usg_equ_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('common.maxchar') }}",
                        uniqueEquipmentInForm: "{{ __('emergency.duplicate_usg_equ') }}",
                        remote: "{{ __('emergency.exist_usg_equ_for_equtyp') }}"
                    }
                });

            }

        });
    </script>
@endpush
