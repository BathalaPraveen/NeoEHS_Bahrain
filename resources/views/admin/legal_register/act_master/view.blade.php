@extends('admin.layouts.layout')
@section('title', 'Act Master View')
@section('pageurl', admin_url('legal-register/masters/act-master/view'))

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
                            <li class="breadcrumb-item" aria-current="page">Legal Register</li>
                            <li class="breadcrumb-item" aria-current="page">Act Master</li>
                            <li class="breadcrumb-item active" aria-current="page">Act Master View</li>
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
                                            <h5 class="card-title">Act Master View</h5>
                                        </div>
                                        <div class="ms-auto">
                                            
                                            <x-button-back
                                                href="{{ admin_url('legal-register/masters/act-master/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />


                                <div class="p-4 border rounded">
                                    <div class="container-bg">
                                        <h5>Act Master Detail</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class=" mb-3 col-md-4 form-input">
                                            <label for="" class="form-label font-weight-bold">Act ID</label>
                                            <div class="view_data">
                                                <p>{{ $actmaster->act_id }}</p>
                                            </div>
                                        </div>

                                        <div class=" mb-3 col-md-4 form-input">
                                            <label for="" class="form-label font-weight-bold">Act Name</label>
                                            <div class="view_data">
                                                <p>{{ $actmaster->act_name }}</p>
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-12 form-input">
                                            <label for="" class="form-label font-weight-bold">Description</label>
                                            <div class="view_data">
                                                <p>{{ $actmaster->description }}</p>
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-4 form-input">
                                            <label class="form-label view_label">{{ __('common.created_by') }}</label>
                                            <div class="view_data">
                                                <p> {{ getusername($actmaster->created_by) }}</p>
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-4 form-input">
                                            <label class="form-label view_label">{{ __('common.created_date') }}</label>
                                            <div class="view_data">
                                                <p>{{ displayDateformat($actmaster->created_at) }}</p>
                                            </div>
                                        </div>
                                        @if ($actmaster->updated_by != null && $actmaster->updated_by != '')
                                            <div class="mb-3 col-md-4 form-input">
                                                <label class="form-label view_label">Updated By</label>

                                                <div class="view_data">
                                                    <p>{{ getusername($actmaster->updated_by) }}</p>
                                                </div>
                                            </div>
                                            <div class="mb-3 col-md-4 form-input">
                                                <label class="form-label view_label">Updated At</label>
                                                <div class="view_data">
                                                    <p>{{ displayDateformat($actmaster->updated_at) }}</p>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="mb-3 col-md-4 form-input">
                                            <label class="form-label view_label">{{ __('common.status') }}</label>
                                            <div class="view_data">
                                                <p>{!! getActiveStatus($actmaster->status) !!}</p>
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
