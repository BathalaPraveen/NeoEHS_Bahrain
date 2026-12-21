@extends('admin.layouts.layout')
@section('title', 'Designation Edit')
@section('pageurl', admin_url('designation/edit'))

@section('content')
@push('style')
<style>
    .require::after {
        content: ' *';
        color: red;
    }
</style>
@endpush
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
                        <li class="breadcrumb-item" aria-current="page">Employee</li>
                        <li class="breadcrumb-item" aria-current="page">Master</li>
                        <li class="breadcrumb-item active" aria-current="page">Designation Edit</li>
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
                                        <h5 class="card-title">Designation Edit</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <x-button-back
                                            href="{{ admin_url('designation/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="designationedit" method="POST"
                                action="{{ admin_url('designation/edit/submit') }}" autocomplete="off">
                                <div class="p-4 border rounded">
                                    <div class="row g-3">
                                        @csrf
                                        <input type="hidden" name="id" id="id" value="{{ encryptId($designation->id) }}">
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.des_id') }}</label>
                                                <input type="text" name="designation_id" class="form-control"
                                                    placeholder="Designation ID"
                                                    value="{{ $designation->designation_id }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.user_role') }}</label>
                                                <select name="user_role" id="user_role"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">{{ __('common.select_role') }}</option>
                                                    @foreach ($designationList as $Designation)
                                                    <option @if ($designation->role == $Designation->id) selected @endif
                                                        value="{{ encryptId($Designation->id) }}">
                                                        {{ $Designation->role_name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.des_name') }}</label>
                                                <input type="text" name="designation_name" id="designation_name"
                                                    class="form-control" placeholder="Location Name"
                                                    value="{{ $designation->designation_name }}">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-end">
                                            <hr>

                                            <x-button-reset class=""></x-button-reset>
                                            <x-button-submit></x-button-submit>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end row-->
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

    $(function() {
        $('#designationedit').validate({
            rules: {
                designation_name: {
                    required: true,
                    remote: {
                        url: "{{ admin_url('designation/unique') }}",
                        type: "post",
                        data: {
                            designation_name: function() {
                                return $("#designation_name").val();
                            },
                            id: function() {
                                return $("#id").val();
                            },
                            _token: "{{ csrf_token() }}"
                        }
                    }
                },
                user_role: {
                    required: true,
                }
            },
            messages: {
                designation_name: {
                    required: "Please enter Designation Name",
                    remote: "Designation Name already exists"
                },
                user_role: {
                    required: "Please Select the User role  ",
                  
                }
            },
            errorElement: "span",
            errorPlacement: function(error, element) {
                error.addClass("invalid-feedback");
                element.closest(".form-input").append(error);
            },
            highlight: function(element) {
                $(element).addClass("is-invalid");
            },
            unhighlight: function(element) {
                $(element).removeClass("is-invalid");
            },
            submitHandler: function(form) {
                form.submit();
            }
        });
    });
</script>
@endpush