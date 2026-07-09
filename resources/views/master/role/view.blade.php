@extends('admin.layouts.layout')
@section('title', __('administration.user_role_view_title'))
@section('pageurl', admin_url('administration/role/list'))

@section('style')
<style>
    .require::after {
        content: ' *';
        color: red;
    }
</style>

@endsection

@section('content')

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
                        <li class="breadcrumb-item" aria-current="page">{{ __('administration.administration') }}</li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('administration.oper_mang') }}</li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('administration.access_control') }}</li>
                        <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('administration/role/list') }}">{{ __('common.user_role_list') }}</a> </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('administration.user_role_view_title') }}</li>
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

                            <div class="d-lg-flex align-items-center gap-3">

                                <div class="position-relative">
                                    <h5 class="card-title">{{ __('administration.user_role_view_heading') }}</h5>
                                </div>
                                <div class="ms-auto">

                                    <a href="{{ admin_url('administration/role/list') }}" data-bs-toggle="tooltip" title="{{ __('common.back') }}"
                                        class="btn btn-primary">
                                        {{ __('common.back') }}
                                    </a>
                                </div>
                            </div>
                            <hr />
                            <div class="card-header card-header-inner">
                                <h5>{{ __('administration.role_details_pdf') }}</h5>
                            </div>

                            <div class="p-4 border rounded">
                                <div class="row g-3">


                                    <div class="col-md-4 form-input">
                                        <label for="designation_id" class="form-label font-weight-bold">{{ __('administration.user_role_id_label') }}</label>
                                        <div>{{ $role->role_id }}</div>
                                    </div>
                                    <div class="col-md-4 form-input">
                                        <label for="designation_name" class="form-label font-weight-bold">{{ __('administration.user_role_name_label') }}</label>
                                        <div>{{ $role->role_name }}</div>
                                    </div>

                                </div>
                            </div>
                        </div>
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
<script type="text/javascript"></script>
@endpush