@extends('admin.layouts.layout')
@section('title', 'Safety Briefing Material Import')
@section('pageurl', admin_url('learning-management/safety-briefing-material/list'))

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
                            <li class="breadcrumb-item " aria-current="page">Learning Management</li>
                            <li class="breadcrumb-item active" aria-current="page">Master</li>
                            <li class="breadcrumb-item active" aria-current="page">Safety Briefing Material</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col">

                    <div class="card border-top border-0 border-4 border-primary">
                        <div class="card-body">
                            <div class="d-lg-flex align-items-center justify-content-between gap-3">

                                <div class="position-relative">
                                    <h5 class="card-title">Safety Briefing Material Import</h5>
                                </div>
                                <div class="">
                                    <div class="d-flex justify-content-end p-2 gap-2">
                                        <x-button-download
                                            href="{{ admin_url('learning-management/safety-briefing-material/sampledownload') }}"></x-button-download>
                                        <x-button-back href="{{ admin_url('learning-management/safety-briefing-material/list') }}"></x-button-back>
                                    </div>

                                </div>
                            </div>
                            <hr />
                            <div class="basic-form">
                                <form method="POST" id="safety_briefing_material_import" enctype="multipart/form-data"
                                    action="{{ admin_url('learning-management/safety-briefing-material/import/submit') }}">
                                    @csrf
                                    <div class="row">
                                        <div class="mb-3 col-md-6 form-input">
                                            <label class="form-label required">Safety Briefing File</label>
                                            <input type="file" name="safety_briefing_material_upload" id="safety_briefing_material_upload" class="form-control"
                                                placeholder="" accept=".xlsx"
                                                    onchange="checkFileExtension(this)">
                                                <small class="form-text text-muted">Only .xlsx files, max 5MB.</small>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="submit-button" style="text-align: right;">
                                        <div class="">
                                            <x-button-submit></x-button-submit>
                                            <x-button-reset class=""></x-button-reset>
                                            <x-button-cancel></x-button-cancel>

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
            $('#safety_briefing_material_import').validate({
                rules: {

                    safety_briefing_material_upload: {
                        required: true,
                        extension: "xlsx",
                        filesize: 5242880,
                    },
                },
                messages: {
                    safety_briefing_material_upload: {
                        required: "Please upload a file",
                        extension: "Please upload an Excel file (.xlsx)",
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
