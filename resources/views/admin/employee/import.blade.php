@extends('admin.layouts.layout')
@section('title', __('administration.employee_import'))
@section('pageurl', admin_url('employee/list'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('administration.emp_manag') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('employee/list') }}">{{ __('administration.employee_list') }}</a> </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('administration.employee_import') }}</li>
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
                                    <div class="d-lg-flex align-items-center justify-content-between gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('administration.employee_import') }}</h5>
                                        </div>
                                        <div class="">
                                            <div class="d-flex justify-content-end p-2 gap-2">
                                                <x-button-download
                                                    href="{{ admin_url('employee/sampledownload') }}"></x-button-download>
                                                <x-button-back href="{{ admin_url('employee/list') }}"></x-button-back>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="basic-form">
                                    <form method="POST" id="employee_import" enctype="multipart/form-data"
                                        action="{{ admin_url('employee/import/submit') }}">
                                        @csrf
                                        <div class="row">
                                            <div class="mb-3 col-md-6 form-input">
                                                <label class="form-label required">{{ __('administration.employee_file') }}</label>
                                                <input type="file" name="employee_upload" id="employee_upload" class="form-control" placeholder="" accept=".xlsx"
                                                    onchange="checkFileExtension(this)">
                                                <small class="form-text text-muted">{{ __('common.xlfilemax5mb') }}</small>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="submit-button" style="text-align: right;">
                                            <div class="">
                                                <x-button-submit></x-button-submit>
                                                <x-button-reset class=""></x-button-reset>
                                                <x-button-cancel></x-button-cancel>
                                            </div>
                                            </div>
                                    </form>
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
    <script type="text/javascript">
        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });
        $(function() {
            $('#employee_import').validate({
                rules: {
                    employee_upload: {
                        required: true,
                        extension: "xlsx",
                        filesize: 5242880,
                    },
                },
                messages: {
                    employee_upload: {
                        required: "{{ __('common.please_upload_file') }}",
                        extension: "{{ __('common.excel_extention') }}",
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
