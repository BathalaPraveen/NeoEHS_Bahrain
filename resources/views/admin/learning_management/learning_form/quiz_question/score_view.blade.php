@extends('admin.layouts.layout')
@section('title', 'Quiz')
@section('pageurl', admin_url('learning-management/learning-form/quiz/attempt-quiz'))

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
                            <li class="breadcrumb-item" aria-current="page">Learning Management</li>
                            <li class="breadcrumb-item" aria-current="page">Learning Form </li>
                            <li class="breadcrumb-item active" aria-current="page">Quiz Questions
                            </li>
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
                                            <h5 class="card-title">Quiz</h5>
                                        </div>
                                        <div class="ms-auto">

                                        
                                            <x-button-back
                                                href="{{ admin_url('learning-management/learning-form/quiz/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="quiz_emp_details" novalidate method="POST"
                                    action="{{ admin_url('learning-management/learning-form/quiz/list') }}"
                                    enctype="multipart/form-data" autocomplete="off">

                                    <div class="p-4 border rounded">
                                        <div class="row g-3">
                                            @csrf

                                            <div class="col-12"
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5 class="mb-0">Percentage </h5>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="shadow p-3 mb-5 bg-white rounded">
                                                    <div class="card-body">

                                                        <div class="col-md-4 form-input">
                                                            <label for="company_name" class="form-label">Percentage</label>
                                                            <p>{{ $percentage }}</p>
                                                        </div>
                                                        <div class="col-md-4 form-input">
                                                            <label for="company_name" class="form-label">Eligibility</label>
                                                            @if ($pass_fail == 'Pass')
                                                                <p class="text-success">{{ $pass_fail }}</p>
                                                            @else
                                                                <p class="text-danger">{{ $pass_fail }}</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-end">
                                            <hr>
                                            <button class="btn btn-primary submit" type="submit" data-bs-toggle="tooltip"
                                                title="Submit">Next</button>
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
