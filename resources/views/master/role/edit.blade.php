@extends('admin.layouts.layout')
@section('title', 'User Role Edit')
@section('pageurl', admin_url('administration/role/list'))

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
                        <li class="breadcrumb-item" aria-current="page">Administration</li>
                        <li class="breadcrumb-item active" aria-current="page">User Role Edit</li>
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
                                        <h5 class="card-title">User Role Edit</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <x-button-back
                                            href="{{ admin_url('administration/role/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="role_edit" method="POST"
                                action="{{ admin_url('administration/role/edit/submit') }}" autocomplete="off">
                                <div class="p-4 border rounded">
                                    <div class="row g-3">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ encryptId($role->id) }}">
                                        <div class="col-md-4 form-input">
                                            <label for="role_id" class="form-label require">User Role
                                                ID</label>
                                            <input type="text" name="role_id" class="form-control" id="role_id"
                                                value="{{ $role->role_id }}" readonly required>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label for="role_name" class="form-label require">User Role
                                                Name</label>
                                            <input type="text" name="role_name" class="form-control"
                                                value="{{ $role->role_name }}" id="role_name" value="" required>
                                        </div>

                                    </div>
                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-end">
                                            <hr>

                                            <x-button-reset class=""></x-button-reset>
                                            <x-button-submit></x-button-submit>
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
<script type="text/javascript">
    $(document).ready(function() {
        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });
    });
    $(function() {
        $('#role_edit').validate({
            rules: {

                role_id: {
                    required: true,
                },
                role_name: {
                    required: true,
                },


            },
            messages: {
                role_id: {
                    required: "Please enter User Role ID",
                },
                role_name: {
                    required: "Please enter User Role Name",
                },
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-input').append(error);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            },
        });
    });
</script>
@endpush
