@extends('admin.layouts.layout')
@section('title', 'Employee Details')
@section('pageurl', admin_url('learning-management/learning-form/quiz/quiz-emp-data/view/'))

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
                            <li class="breadcrumb-item" aria-current="page">Quiz </li>
                            <li class="breadcrumb-item active" aria-current="page">Employee Details</li>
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
                                            <h5 class="card-title">Employee Details</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('learning-management/learning-form/quiz/list') }}"></x-button-back>

                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="safety_brief_material_edit" novalidate method="POST"
                                    action="{{ admin_url('learning-management/learning-form/contractor-registration-company/edit/submit') }}"
                                    enctype="multipart/form-data">
                                    @csrf

                                    @foreach ($employeeDetails as $empDet)
                                        <div class="card shadow-sm mb-4">
                                            <div class="card-body">
                                                <div class="row g-3">

                                                    <div class="col-md-3 form-input">
                                                        <label for="ssm_number" class="form-label">Employee Name</label>
                                                        <p class="mb-0">{{ $empDet->emp_worker_name }}</p>
                                                    </div>

                                                    <div class="col-md-3 form-input">
                                                        <label for="company_name" class="form-label">ID Type</label>
                                                        <p class="mb-0">
                                                            {{ $empDet->id_type == 1 ? 'IC Number' : 'Passport Number' }}
                                                        </p>
                                                    </div>

                                                    @if ($empDet->id_type == 1)
                                                        <div class="col-md-3 form-input">
                                                            <label for="pic_name" class="form-label">IC Number</label>
                                                            <p class="mb-0">{{ $empDet->ic_number }}</p>
                                                        </div>
                                                    @else
                                                        <div class="col-md-3 form-input">
                                                            <label for="pic_name" class="form-label">Passport Number</label>
                                                            <p class="mb-0">{{ $empDet->passport_number }}</p>
                                                        </div>
                                                    @endif

                                                    @if ($empDet->pass_fail)
                                                        <div class="col-md-3 form-input">
                                                            <label for="email_id" class="form-label">Result</label>
                                                            <p class="mb-0">{{ $empDet->pass_fail }}</p>
                                                        </div>
                                                    @else
                                                        <div class="col-md-3 form-input">
                                                            <label for="email_id" class="form-label">Result</label>
                                                            <p class="mb-0">Not Attended</p>
                                                        </div>
                                                    @endif

                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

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
