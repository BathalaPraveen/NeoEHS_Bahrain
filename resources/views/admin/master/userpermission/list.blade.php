@extends('admin.layouts.layout')

@section('title', __('administration.user_permission'))
@section('pageurl', admin_url('administration/permission/list'))

@section('content')
<div class="main-content app-content">
    <div class="container-fluid">

        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <div class="">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('administration.administration') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('administration.users_breadcrumb') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('administration.permission') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <div class="row">
            <div class="col-12">
                <div class="card mainCard">
                    <div class="card-body">
                        <div class="card-header">
                            <div class="d-lg-flex align-items-center gap-3">
                                <div class="position-relative">
                                    <h5 class="card-title">{{ __('administration.user_permission') }}</h5>
                                </div>
                                <div class="ms-auto">
                                </div>
                            </div>
                        </div>

                        <hr />

                        <form id="userpermission" action="{{ admin_url('administration/permission/update') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="col-md-4 form-input">
                                        <select name="role" id="role" class="form-control select2" required>
                                            <option value="">{{ __('administration.select_role') }}</option>
                                            @foreach ($roleList as $role)
                                                <option value="{{ encryptId($role->id) }}">{{ $role->role_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="table-responsive">
                                <table id="example2" class="table table-striped table-bordered datatable-list">
                                    <thead>
                                        <tr>
                                            <th>{{ __('administration.menu') }}</th>
                                            <th>{{ __('common.add') }}</th>
                                            <th>{{ __('common.edit') }}</th>
                                            <th>{{ __('common.view') }}</th>
                                            <th>{{ __('common.delete') }}</th>
                                            <th>{{ __('common.export') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {!! $menuList !!}
                                    </tbody>
                                </table>

                                <hr>

                                <div class="card-bottom">
                                    <div class="col-12 mt-2 mb-3">
                                        <button class="btn btn-primary" type="submit" data-bs-toggle="tooltip" title="{{ __('common.save') }}">{{ __('common.submit') }}</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@push('script')
<script type="text/javascript">
    $(function () {
        $('#userpermission').validate({
            rules: {
                role: {
                    required: true,
                },
            },
            messages: {
                role: {
                    required: "{{ __('administration.select_role_required') }}",
                },
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-input').append(error);
            },
            highlight: function (element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid');
            },
        });
    });

    $('.parent').change(function () {
        var id = $(this).data('id');
        $(this).closest('tbody').find('.' + id).prop('checked', this.checked);
    });

    const childCheckboxes = document.querySelectorAll('.child');
    childCheckboxes.forEach((childCheckbox) => {
        childCheckbox.addEventListener('click', function () {
            const parentClasses = this.classList;
            console.log(parentClasses);
        });
    });

    $(document).ready(function () {
        $("#role").on("change", function () {
            $("#userpermission input[type=checkbox]").prop("checked", false);
            var id = $(this).val();
            if (id === '') return;

            $.ajax({
                url: "{{ admin_url('administration/permission/get') }}",
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: { id: id },
                success: function (response) {
                    if (response.status === "success" && response.userpermission) {
                        response.userpermission.forEach(function (permissionName) {
                            $(":checkbox[name='" + permissionName + "']").prop("checked", true);
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.error("AJAX request failed: " + error);
                }
            });
        });
    });
</script>
@endpush