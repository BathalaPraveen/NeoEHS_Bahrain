@extends('admin.layouts.layout')
@section('title', __('administration.contractor_view'))
@section('pageurl', admin_url('contractor/list'))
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
                        <li class="breadcrumb-item">{{ __('administration.contractor_management') }}</li>
                        <li class="breadcrumb-item"><a href="{{ admin_url('contractor/list') }}"
                                class="">{{ __('administration.contractor_label') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('administration.contractor_view') }}</li>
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
                                        <h5 class="card-title">{{ __('administration.contractor_view') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('contractor/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <div class="row">
                                <div class="col-12">
                                    <div class="card p-3">
                                             <div class="container-bg p-9"><b>{{ __('administration.basic_details') }}</b></div>
                                        <div class="card-body p-0">
                                            <table class="table table-bordered" style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 20%;"><b>{{ __('common.contract_id') }}</b></td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%;">{{ $contractor->cont_id ?? '-' }}</td>
                                                        <td style="width: 20%;"><b>{{ __('common.contract_name') }}</b></td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%;">{{ $contractor->cont_name ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>{{ __('administration.gender') }}</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td>{{ $contractor->cont_gender ?? '-' }}</td>
                                                        <td><b>{{__('common.dob')}}</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td>{{ Displaydateformat($contractor->cont_dob) ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>{{ __('common.email') }}</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td>{{ $contractor->cont_email_id ?? '-' }}</td>
                                                        <td><b>{{ __('common.ph_num') }}</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td>{{ $contractor->cont_phone_no ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>{{ __('administration.company_specialization') }}</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td>{{ $contractor->cont_special ?? '-' }}</td>
                                                        <td><b>{{ __('common.des_name') }}</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td>{{ $contractor->cont_designation ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>{{ __('administration.contractor_id_type') }}</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td>{{ $contractor->cont_id_type ?? '-' }}</td>
                                                        <td><b>{{ __('administration.nric_passport_no') }}</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td>{{ $contractor->cont_id_number ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>{{ __('administration.address') }}</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td>{{ $contractor->cont_address ?? '-' }}</td>
                                                        <td><b>{{ __('administration.city') }}</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td>{{ $contractor->cont_city ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>{{ __('administration.country') }}</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td>{{ $contractor->cont_country ?? '-' }}</td>
                                                        <td><b>{{ __('administration.postal_code') }}</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td>{{ $contractor->cont_postal_code ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;"><b>{{ __('administration.nationality') }}</b></td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;" colspan="4">
                                                            {{ $contractor->cont_nationality ?? '-' }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <b>{{ __('common.loc_details') }}</b>
                                            </div>
                                            <div class="card-body p-0">
                                                <table class="table table-bordered"
                                                    style="width: 100%; margin-bottom: 0;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 20%;"><b>{{ __('common.company_name') }}</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%;">{{ $contractor->company_name ?? '-'
                                                                }}</td>
                                                            <td style="width: 20%;"><b>{{ __('common.loc_name') }}</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%;">{{ $contractor->location_name ?? '-'
                                                                }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>{{ __('common.unit_name') }}</b></td>
                                                            <td style="text-align: center;">:</td>
                                                            <td>{{ $contractor->unit_name ?? '-' }}</td>
                                                            <td><b>{{ __('common.dept_name') }}</b></td>
                                                            <td style="text-align: center;">:</td>
                                                            <td>{{ $contractor->department_name ?? '-' }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <b>{{ __('administration.competency_details') }}</b>
                                                </div>
                                                <div class="card-body p-0">
                                                    <table class="table table-bordered"
                                                        style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%;"><b>{{ __('administration.competency_certificate_name') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%;">{{
                                                                    $competencyCertificates->first()->cert_name ?? '-'
                                                                    }}</td>
                                                                <td style="width: 20%;"><b>{{ __('common.start_date') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%;">{{
                                                                    Displaydateformat($competencyCertificates->first()->cert_start_date)
                                                                    ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.end_date') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td>{{
                                                                    Displaydateformat($competencyCertificates->first()->cert_end_date)
                                                                    ?? '-' }}</td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.status') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td>{{ isset($competencyCertificates) ?
                                                                    ($competencyCertificates->first()->cert_status ==
                                                                    'Y' ? __('administration.competent') : __('administration.not_competent')) : '-' }}</td>
                                                            </tr>
                                                            <tr class="last-row">
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('administration.competency_certificate') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;" colspan="4">
                                                                    <div class="fileinput-preview img-thumbnail"
                                                                        style="width: 200px; height: 150px; text-align: center;">
                                                                         @php
                                                                            $certPath = $competencyCertificates->first()->cert_path ?? null;
                                                                        @endphp
                                                                        @if($certPath)
                                                                            @php $ext = strtolower(pathinfo($certPath, PATHINFO_EXTENSION)); @endphp
                                                                            @if($ext === 'pdf')
                                                                                <a href="{{ asset($certPath) }}" target="_blank" class="btn btn-sm btn-info mt-2">
                                                                                    <i class="bx bx-file"></i> {{ __('common.view') }} PDF
                                                                                </a>
                                                                            @else
                                                                                <img src="{{ asset($certPath) }}"
                                                                                    alt="{{ __('administration.competency_certificate') }}"
                                                                                    style="max-width:100%; max-height:100%; border-radius:5px;" />
                                                                            @endif
                                                                        @else
                                                                            <img src="{{ asset('assets/images/photo.png') }}"
                                                                                alt="{{ __('common.no_data_found') }}"
                                                                                style="max-width:100%; max-height:100%; border-radius:5px;" />
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <b>{{ __('administration.other_competency_details') }}</b>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <table class="table table-bordered"
                                                            style="width: 100%; margin-bottom: 0;">
                                                            <thead style="background: #f1f1f1;">
                                                                <tr>
                                                                    <th style="width: 25%;">{{ __('administration.competency_certificate_name') }}</th>
                                                                    <th style="width: 15%;">{{ __('common.start_date') }}</th>
                                                                    <th style="width: 15%;">{{ __('common.end_date') }}</th>
                                                                    <th style="width: 35%;">{{ __('administration.competency_certificate') }}</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($otherCertificates as $certificate)
                                                                <tr>
                                                                    <td>{{ $certificate->cert_name ?? '-' }}</td>
                                                                    <td>{{
                                                                        Displaydateformat($certificate->cert_start_date)
                                                                        ?? '-' }}</td>
                                                                    <td>{{
                                                                        Displaydateformat($certificate->cert_end_date)
                                                                        ?? '-' }}</td>
                                                                    <td>
                                                                        <div class="fileinput-preview img-thumbnail"
                                                                            style="width: 200px; height: 150px; text-align: center;">
                                                                            @php $ext = strtolower(pathinfo($certificate->cert_path, PATHINFO_EXTENSION)); @endphp
                                                                            @if($ext === 'pdf')
                                                                                <a href="{{ asset($certificate->cert_path) }}" target="_blank" class="btn btn-sm btn-info">
                                                                                    <i class="bx bx-file"></i> {{ __('administration.view_pdf') }} 
                                                                                </a>
                                                                            @else
                                                                                <img src="{{ asset($certificate->cert_path) }}"
                                                                                    style="max-width: 100%; max-height: 100%; border-radius: 5px;" />
                                                                            @endif
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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