@extends('admin.layouts.layout')
@section('title', 'Add Procedure to follow')
@section('pageurl', admin_url('emergency/proceduretofollow'))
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
                            <li class="breadcrumb-item" aria-current="page">Emergency Management</li>
                            <li class="breadcrumb-item" aria-current="page">Master</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('emergency/proceduretofollow') }}">Procedure to follow List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add Procedure to follow</li>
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
                                            <h5 class="card-title">Add Procedure to follow</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('emergency/proceduretofollow') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="dis_pro_data" novalidate method="POST"
                                    action="{{ admin_url('emergency/proceduretofollow/add/submit') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div class="row m-2">
                                        <div class="col-md-4 m-1 mt-0 mb-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Disaster Type</label>
                                                <select name="disaster_type" id="disaster_type" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">Select Disaster Type</option>
                                                    @foreach ($typ_disaster as $dis)
                                                        <option value="{{ encryptId($dis->id) }}">
                                                            {{ $dis->typeof_disasters }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4" id="dis-section">
                                            <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2"
                                                id="card-header-box">

                                                <h5>Procedure to follow</h5>
                                                <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                    <i class="fa fa-plus-square"></i> Add More
                                                </span>
                                            </div>
                                            <div class="col-md-12 mt-3 dis-box">
                                                <div class="d-flex position-relative gap-2">
                                                    <div class="flex-grow-1">
                                                        <input type="text" name="procedures[1]"
                                                            class="form-control dis-field"
                                                            placeholder="Enter Procedure to follow">

                                                    </div>
                                                    <button type="button" class="btn btn-danger delete-dis"
                                                        style="height: 100%;">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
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
        $(document).ready(function () {

            $.validator.addMethod("uniqueEquipmentInForm", function(value, element) {

            let currentVal = value.trim().toLowerCase();
            let isDuplicate = false;

            $('input[name^="procedures["]').not(element).each(function() {
                if ($(this).val().trim().toLowerCase() === currentVal) {
                    isDuplicate = true;
                    return false;
                }
            });

            return !isDuplicate;

        }, "Duplicate Procedure to follow in the form");
    $('#dis_pro_data').validate({
        rules: {
            disaster_type: {
                required: true,
            },
            'procedures[1]': {
                required: true,
                minlength: 3,
                maxlength: 100,
                uniqueEquipmentInForm: true,
                normalizer: function (value) {
                    return $.trim(value);
                },
                remote: {
                    url: "{{ admin_url('emergency/proceduretofollow/unique') }}",
                    type: "post",
                    data: {
                        _token: "{{ csrf_token() }}",
                        procedures: function () {
                            return $('input[name="procedures[1]"]').val();
                        },
                        disaster_type: function () {
                            return $('#disaster_type').val();
                        }
                    }
                }
            }
        },
        messages: {
            disaster_type: {
                required: "Disaster type is required",
            },
            'procedures[1]': {
                required: "Procedure to follow is required",
                minlength: "Minimum 3 characters",
                maxlength: "Maximum 100 characters",
                uniqueEquipmentInForm: "Duplicate Procedure to follow in the form",
                remote: "Procedure to follow already exists for Disaster type"
            }
        },
        errorElement: 'span',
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
        }
    });

    // Add More eque
    let id = 1;

    $('.addMorcerti').click(function () {
        id++;

        let inputName = `procedures[${id}]`;

        let inputGroup = `
    <div class="col-md-12 mt-3 dis-box">
        <div class="d-flex gap-2">
            <div class="flex-grow-1">
                <input type="text" name="${inputName}"
                    class="form-control dis-field"
                    placeholder="Enter Procedure to follow">
            </div>
            <button type="button" class="btn btn-danger delete-dis" style="height: 38px;">
                <i class="fa fa-trash"></i>
            </button>
        </div>
    </div>
`;

        $('#dis-section').append(inputGroup);

        $(`input[name="${inputName}"]`).rules("add", {
            required: true,
            minlength: 3,
            maxlength: 100,
            uniqueEquipmentInForm: true,
            normalizer: function (value) {
                return $.trim(value);
            },
            remote: {
                url: "{{ admin_url('emergency/proceduretofollow/unique') }}",
                type: "post",
                data: {
                    _token: "{{ csrf_token() }}",
                    procedures: function () {
                        return $(`input[name="${inputName}"]`).val();
                    },
                    disaster_type: function () {
                        return $('#disaster_type').val();
                    }
                }
            },
            messages: {
                required: "Procedure to follow is required",
                minlength: "Minimum 3 characters",
                maxlength: "Maximum 100 characters",
                uniqueEquipmentInForm: "Duplicate Procedure to follow in the form",
                remote: "Procedure to follow already exists for selected Disaster type"
            }
        });
    });

    // Delete eque
    $(document).on('click', '.delete-dis', function () {
        if ($('.dis-box').length > 1) {
            $(this).closest('.dis-box').remove();
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'At least one Procedure to follow is required!',
                confirmButtonText: 'OK'
            });
        }
    });

});
    </script>
@endpush
