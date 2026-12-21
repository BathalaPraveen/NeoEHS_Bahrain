@extends('admin.layouts.layout')
@section('title', 'Project Edit')
@section('pageurl', admin_url('project/edit'))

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
                        <li class="breadcrumb-item" aria-current="page">Master</li>
                        <li class="breadcrumb-item active" aria-current="page">Project Edit</li>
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
                                        <h5 class="card-title">Project Edit</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <x-button-back
                                            href="{{ admin_url('project/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="projectedit" method="POST"
                                action="{{ admin_url('project/edit/submit') }}" autocomplete="off">
                                <div class="p-4 border rounded">
                                    <div class="row g-3">
                                        @csrf
                                        <input type="hidden" name="id" id="id" value="{{ encryptId($project->id) }}">
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.project_id') }}</label>
                                                <input type="text" name="project_id" class="form-control"
                                                    placeholder="Project ID"
                                                    value="{{ $project->project_id }}" readonly>
                                            </div>
                                        </div>
                                     
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.project_name') }}</label>
                                                <input type="text" name="project_name" id="project_name"
                                                    class="form-control" placeholder="Project Name"
                                                    value="{{ $project->project_name }}">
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
        $('#projectedit').validate({
            rules: {
                project_name: {
                    required: true,
                    remote: {
                        url: "{{ admin_url('project/unique') }}",
                        type: "post",
                        data: {
                            project_name: function() {
                                return $("#project_name").val();
                            },
                            id: function() {
                                return $("#id").val(); 
                            },
                            _token: "{{ csrf_token() }}"
                        }
                    }
                }
            },
            messages: {
                project_name: {
                    required: "Please enter Project Name",
                    remote: "Project Name already exists"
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