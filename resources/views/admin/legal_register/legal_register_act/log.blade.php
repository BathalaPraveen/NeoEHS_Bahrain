@extends('admin.layouts.layout')
@section('title', 'Legal Form Log')
@section('pageurl', admin_url('legal-register/legal-register-act/list'))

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
                            <li class="breadcrumb-item" aria-current="page">Legal Register</li>
                            <li class="breadcrumb-item" aria-current="page">Legal Register Act</li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register Log</li>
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
                                            <h5 class="card-title">Legal Register Logs</h5>
                                        </div>
                                        <div class="ms-auto">

                                            <x-button-back
                                                href="{{ admin_url('legal-register/legal-register-act/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="card">
                                    <div class="card-body">
                                        @forelse  ($status_logs as $index => $logs)
                                            <div class="card-header">
                                                <div class="d-lg-flex align-items-center gap-3">
                                                    <div class="position-relative">
                                                        <h5 class="card-title">Legal Register Approvals -
                                                            {{ $index }}
                                                        </h5>
                                                    </div>
                                                </div>
                                            </div>
                                            @if (count($logs) >= 0)
                                                <table
                                                    class="table table-bordered table-hover table-striped align-middle mb-3">
                                                    <thead class="table-primary">
                                                        <tr>
                                                            <th scope="col">Sno</th>
                                                            <th scope="col">Status</th>
                                                            <th scope="col">Action Taken By</th>
                                                            <th scope="col">Remarks</th>
                                                            <th scope="col">Action Taken At</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $i = 1;
                                                        @endphp
                                                        @foreach ($logs as $status)
                                                            <tr>
                                                                <td>{{ $i }}</td>
                                                                <td>{!! DisplayLegalregisterStatus($status->legal_status) !!}</td>
                                                                <td>{{ getusername($status->created_by) }}</td>
                                                                <td>{{ $status->remarks }}</td>
                                                                <td>{{ displaydateformat($status->created_at) }}</td>
                                                            </tr>
                                                            @php
                                                                $i++;
                                                            @endphp
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            @else
                                                <p class="text-black">No Data Found</p>
                                            @endif
                                        @empty
                                            <p class="fw-bold text-center fs-4">No Compliance Found</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
@push('script')
@endpush
