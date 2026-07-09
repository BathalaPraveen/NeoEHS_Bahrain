@extends('admin.layouts.layout')
@section('title', __('administration.contractor_edit'))
@section('pageurl', url('contractor/list'))
@section('content')
    @push('style')
        <style>
            .fa {
                color: #fff !important;
                font-size: 10px;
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('administration.administration') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('administration.contractor_management') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('contractor/list') }}">{{ __('administration.contractor_list') }}</a> </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('administration.contractor_edit') }}</li>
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
                                            <h5 class="card-title">{{ __('administration.contractor_edit') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('contractor/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form method="POST" id="contractoredit" action="{{ admin_url('contractor/edit/submit') }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div>
                                            <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                 <label for=""
                                                class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                    id="card-header-box">{{ __('administration.basic_details') }}</label>
                                                <input type="hidden" name="contractor_id" id="contractor_id"
                                                    value="{{ encryptId($contractor->id) }}">
                                                <input type="hidden" name="user_id" id="user_id" class="form-control"
                                                    value="{{ $contractor->user_id }}">
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label
                                                            class="form-label require">{{ __('common.contract_id') }}</label>
                                                        <input type="text" name="cont_id" id="cont_id"
                                                            class="form-control" value="{{ $contractor->cont_id }}">
                                                        <span class="text-danger cont_id_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label
                                                            class="form-label require">{{ __('common.contract_name') }}</label>
                                                        <input type="text" name="cont_name" id='cont_name'
                                                            class="form-control" value="{{ $contractor->cont_name }}">
                                                        <span class="text-danger cont_name_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('administration.gender') }}</label>
                                                        <select name="cont_gender" id="cont_gender"
                                                            class="form-control select2" style="width: 100%;">
                                                            <option value="">{{ __('administration.select_gender') }}</option>
                                                            <option value="Male"
                                                                {{ $contractor->cont_gender === 'Male' ? 'selected' : '' }}>
                                                                {{ __('common.male') }}
                                                            </option>
                                                            <option value="Female"
                                                                {{ $contractor->cont_gender === 'Female' ? 'selected' : '' }}>
                                                                {{ __('common.female') }}
                                                            </option>
                                                            <option value="Other"
                                                                {{ $contractor->cont_gender === 'Other' ? 'selected' : '' }}>
                                                                {{ __('common.other') }}
                                                            </option>
                                                        </select>
                                                        <span class="text-danger cont_gender_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('common.dob') }}</label>
                                                        <input type="date" id='cont_dob' name="cont_dob"
                                                            class="form-control" value="{{ $contractor->cont_dob }}">
                                                        <span class="text-danger cont_dob_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('common.email') }}</label>
                                                        <input type="text" id='cont_email_id' name="cont_email_id"
                                                            class="form-control" value="{{ $contractor->cont_email_id }}">
                                                        <span class="text-danger cont_email_id_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label
                                                            class="form-label require">{{ __('common.ph_num') }}</label>
                                                        <input type="text" id='cont_phone_no' name="cont_phone_no"
                                                            class="form-control"
                                                            value="{{ $contractor->cont_phone_no }}">
                                                        <span class="text-danger cont_phone_no_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('administration.company_specialization') }}</label>
                                                        <input type="text" name="cont_special" id='cont_special'
                                                            class="form-control" value="{{ $contractor->cont_special }}">
                                                        <span class="text-danger cont_special_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label
                                                            class="form-label require">{{ __('common.des_name') }}</label>
                                                        <input type="text" name="cont_designation"
                                                            id='cont_designation' class="form-control"
                                                            value="{{ $contractor->cont_designation }}">
                                                        <span class="text-danger cont_designation_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('administration.contractor_id_type') }}</label>
                                                        <select name="cont_id_type" id="cont_id_type"
                                                            class="form-control select2" style="width: 100%;">
                                                            <option value="">{{ __('administration.select_id_type') }}</option>
                                                            <option value="NRIC"
                                                                {{ $contractor->cont_id_type === 'NRIC' ? 'selected' : '' }}>
                                                                {{ __('administration.nric') }}
                                                            </option>
                                                            <option value="PASSPORT"
                                                                {{ $contractor->cont_id_type === 'PASSPORT' ? 'selected' : '' }}>
                                                                {{ __('administration.passport') }}
                                                            </option>
                                                        </select>
                                                        <span class="text-danger cont_id_type_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('administration.nric_passport_no') }}</label>
                                                        <input type="text" id='cont_id_number' name="cont_id_number"
                                                            class="form-control"
                                                            value="{{ $contractor->cont_id_number }}">
                                                        <span class="text-danger cont_id_number_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('administration.address') }}</label>
                                                        <input type="text" name="cont_address" id='cont_address'
                                                            class="form-control" value="{{ $contractor->cont_address }}">
                                                        <span class="text-danger cont_address_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('administration.city') }}</label>
                                                        <input type="text" name="cont_city" id='cont_city'
                                                            class="form-control" value="{{ $contractor->cont_city }}">
                                                        <span class="text-danger cont_city_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('administration.country') }}</label>
                                                        <input type="text" name="cont_country" id='cont_country'
                                                            class="form-control" value="{{ $contractor->cont_country }}">
                                                        <span class="text-danger cont_country_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('administration.postal_code') }}</label>
                                                        <input type="text" name="cont_postal_code"
                                                            id='cont_postal_code' class="form-control"
                                                            value="{{ $contractor->cont_postal_code }}">
                                                        <span class="text-danger cont_postal_code_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('administration.nationality') }}</label>
                                                        <select name="cont_nationality" id="cont_nationality"
                                                            class="form-control select2" style="width: 100%;">
                                                            <option value="">{{ __('administration.select_nationality') }}</option>
                                                            <option value="Indian"
                                                                {{ $contractor->cont_nationality === 'Indian' ? 'selected' : '' }}>
                                                                {{ __('common.indian') }}
                                                            </option>
                                                            <option value="Other"
                                                                {{ $contractor->cont_nationality !== 'Indian' ? 'selected' : '' }}>
                                                                {{ __('common.other') }}
                                                            </option>
                                                        </select>
                                                        <span class="text-danger cont_nationality_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 {{ $contractor->cont_nationality !== 'Indian' ? '' : 'd-none' }}" id="other_nationality_div">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('administration.enter_nationality') }}</label>
                                                        <input type="text" name="other_nationality" id="other_nationality"
                                                            class="form-control"
                                                            value="{{ $contractor->cont_nationality !== 'Indian' ? $contractor->cont_nationality : '' }}"
                                                            data-original="{{ $contractor->cont_nationality }}"
                                                            placeholder="{{ __('administration.enter_nationality') }}">
                                                        <span class="text-danger other_nationality_error" style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                 <label for=""
                                                class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                    id="card-header-box">{{ __('common.loc_details') }}</label>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label
                                                            class="form-label require">{{ __('common.company_name') }}</label>
                                                        <select name="cont_company" id="cont_company"
                                                            class="form-control select2" style="width: 100%">
                                                            <option value="">{{ __('common.select_comp') }}</option>
                                                            @foreach ($companyList as $list)
                                                                <option value="{{ encryptId($list->id) }}"
                                                                    @if ($contractor->cont_company == $list->id) selected @endif>
                                                                    {{ $list->company_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <span class="text-danger cont_company_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label
                                                            class="form-label require">{{ __('common.loc_name') }}</label>
                                                        <select name="cont_location" id="cont_location"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value="">{{ __('common.select_loc') }}</option>
                                                        </select>
                                                        <span class="text-danger cont_location_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label
                                                            class="form-label require">{{ __('common.unit_name') }}</label>
                                                        <select name="cont_unit" id="cont_unit"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value="">{{ __('common.select_unit') }}</option>
                                                        </select>
                                                        <span class="text-danger cont_unit_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label
                                                            class="form-label require">{{ __('common.dept_name') }}</label>
                                                        <select name="cont_dept" id="cont_dept"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value="">{{ __('common.select_dept') }}</option>
                                                        </select>
                                                        <span class="text-danger cont_dept_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                 <label for=""
                                                class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                    id="card-header-box">
                                                    {{ __('administration.competency_details') }}
                                                </label>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('administration.competency_certificate_name') }}</label>
                                                        <input type="text" name="cert_name" id="cert_name"
                                                            class="form-control cert_name"
                                                            value="{{ $competencyCertificates->first()->cert_name }}">
                                                        <span class="text-danger cert_name_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label
                                                            class="form-label require">{{ __('common.start_date') }}</label>
                                                        <input type="date" id="cert_start_date" name="cert_start_date"
                                                            class="form-control cert_start_date"
                                                            value="{{ $competencyCertificates->first()->cert_start_date }}">
                                                        <span class="text-danger cert_start_date_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label
                                                            class="form-label require">{{ __('common.end_date') }}</label>
                                                        <input type="date" id="cert_end_date" name="cert_end_date"
                                                            class="form-control cert_start_date"
                                                            value="{{ $competencyCertificates->first()->cert_end_date }}">
                                                        <span class="text-danger cert_end_date_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label
                                                            class="form-label require">{{ __('common.status') }}</label>
                                                        <select name="cert_status" id="cert_status"
                                                            class="form-control select2 cert_status" style="width: 100%;">
                                                            <option value="">{{ __('administration.select_status') }}</option>
                                                            <option value="Y"
                                                                {{ isset($competencyCertificates) && $competencyCertificates->first()->cert_status == 'Y' ? 'selected' : '' }}>
                                                                {{ __('administration.competent') }}</option>
                                                            <option value="N"
                                                                {{ isset($competencyCertificates) && $competencyCertificates->first()->cert_status == 'N' ? 'selected' : '' }}>
                                                                {{ __('administration.not_competent') }}</option>
                                                        </select>
                                                        <span class="text-danger cert_status_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label>{{ __('administration.competency_certificate') }}</label>
                                                        <div id="fileuploadrow" class="row">
                                                            <div class="fileinput fileinput-new"
                                                                data-provides="fileinput">
                                                                <div class="fileinput-preview img-thumbnail d-flex align-items-center justify-content-center text-center"
                                                                    data-trigger="fileinput"
                                                                    style="width: 200px; height: 150px;">
                                                                    {{-- NEW --}}
                                                                    @php $certPath = $competencyCertificates->first()->cert_path; @endphp
                                                                    @if ($certPath)
                                                                        @if (strtolower(pathinfo($certPath, PATHINFO_EXTENSION)) === 'pdf')
                                                                            <a href="{{ asset($certPath) }}"
                                                                                target="_blank"
                                                                                class="btn btn-sm btn-info mt-2">
                                                                                <i class="bx bx-file"></i> {{ __('common.view') }} PDF
                                                                            </a>
                                                                        @else
                                                                            <img src="{{ asset($certPath) }}"
                                                                                alt="{{ __('administration.competency_certificate') }}"
                                                                                style="max-width: 100%; max-height: 100%;" />
                                                                        @endif
                                                                    @else
                                                                        <img src="{{ asset('assets/images/photo.png') }}"
                                                                            alt="{{ __('common.no_data_found') }}" />
                                                                    @endif
                                                                </div>
                                                                <div style="margin-right: 5px;">
                                                                    <span class="btn-file" style="display: inline-block;">
                                                                        <span
                                                                            class="btn btn-sm btn-primary fileinput-new">{{ __('administration.upload_attachment') }}</span>
                                                                        <span
                                                                            class="btn btn-sm btn-warning fileinput-exists">{{ __('administration.change') }}</span>
                                                                        <input type="file" name="competency_certi[]"
                                                                            accept="image/*,application/pdf"
                                                                            class="initialfilerequire"
                                                                            data-msg-accept="Accepts only pdf, jpg, jpeg, png, gif images"
                                                                            data-msg-required="Please upload document">
                                                                        @if ($competencyCertificates->isNotEmpty())
                                                                            <input type="hidden" id="existing_cert_path"
                                                                                name=existing_cert_path[]
                                                                                value="{{ $competencyCertificates->first()->cert_path }}">
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <span class="error fileuploaderror"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                 <label for=""
                                                class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                    id="card-header-box">
                                                    {{ __('administration.other_competency_details') }}
                                                    <span class="btn btn-xs btn-success float-end addMorcerti"
                                                        id="">
                                                        <i class="fa fa-plus-square"> {{ __('common.add_more') }}</i>
                                                    </span>
                                                </label>
                                                <div class="competency-details mt-0">
                                                    @if ($otherCertificates && count($otherCertificates) > 0)
                                                        @foreach ($otherCertificates as $certificate)
                                                            <div class="row mt-3 competency-row"
                                                                style="border: 2px solid rgb(238, 100, 21); border-radius: 5px; padding: 10px;">
                                                                <div>
                                                                    <a href="javascript:void(0);"
                                                                        class="remove-btn btn btn-danger float-end mr-2 shadow-sm d-flex align-items-center justify-content-center"
                                                                        data-id="{{ $certificate->comp_cert_id }}"
                                                                        style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                                                                        <i class="fa fa-minus"></i>
                                                                    </a>
                                                                    <span
                                                                        class="addMorcerti btn btn-primary float-end mr-2 shadow-sm d-flex align-items-center justify-content-center"
                                                                        data-count="${count}"
                                                                        style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                                                                        <i class="fa fa-plus"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="hidden" name="id[]"
                                                                    value="{{ $certificate->comp_cert_id }}">
                                                                <div class="col-md-4">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label require">{{ __('administration.competency_certificate_name') }}</label>
                                                                        <input type="text" name="other_cert_name[]"
                                                                            class="form-control other_cert_name"
                                                                            placeholder="{{ __('administration.enter_certificate_name') }}"
                                                                            value="{{ $certificate->cert_name }}">
                                                                        <span class="text-danger other_cert_name_error"
                                                                            style="font-size: 12px;"></span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group form-input">
                                                                        <label
                                                                            class="form-label require">{{ __('common.start_date') }}</label>
                                                                        <input type="date"
                                                                            name="other_cert_start_date[]"
                                                                            class="form-control other_cert_start_date"
                                                                            value="{{ $certificate->cert_start_date }}">
                                                                        <span
                                                                            class="text-danger other_cert_start_date_error"
                                                                            style="font-size: 12px;"></span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group form-input">
                                                                        <label
                                                                            class="form-label require">{{ __('common.end_date') }}</label>
                                                                        <input type="date" name="other_cert_end_date[]"
                                                                            class="form-control other_cert_end_date"
                                                                            value="{{ $certificate->cert_end_date }}">
                                                                        <span class="text-danger other_cert_end_date_error"
                                                                            style="font-size: 12px;"></span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4 mt-2">
                                                                    <div class="form-group form-input">
                                                                        <label>{{ __('administration.competency_certificate') }}</label>
                                                                        <div class="fileinput fileinput-new"
                                                                            data-provides="fileinput">
                                                                            <div class="fileinput-preview img-thumbnail d-flex align-items-center justify-content-center text-center"
                                                                                data-trigger="fileinput"
                                                                                style="width: 200px; height: 150px;">
                                                                                {{-- NEW --}}
                                                                                @php $ext = strtolower(pathinfo($certificate->cert_path, PATHINFO_EXTENSION)); @endphp
                                                                                @if ($ext === 'pdf')
                                                                                    <a href="{{ asset($certificate->cert_path) }}"
                                                                                        target="_blank"
                                                                                        class="btn btn-sm btn-info mt-2">
                                                                                        <i class="bx bx-file"></i> {{ __('common.view') }} PDF
                                                                                    </a>
                                                                                @else
                                                                                    <img data-id="{{ $certificate->comp_cert_id }}"
                                                                                        src="{{ asset($certificate->cert_path) }}"
                                                                                        alt="{{ __('administration.competency_certificate') }}"
                                                                                        style="max-width: 100%; max-height: 100%;" />
                                                                                @endif
                                                                            </div>
                                                                            <div style="margin-right: 5px;">
                                                                                <span class="btn-file"
                                                                                    style="display: inline-block;">
                                                                                    <span
                                                                                        class="btn btn-sm btn-primary fileinput-new">{{ __('administration.upload_attachment') }}</span>
                                                                                    <span
                                                                                        class="btn btn-sm btn-warning fileinput-exists">{{ __('administration.change') }}</span>
                                                                                    <input type="file"
                                                                                        name="other_competency_certi[]"
                                                                                        accept="image/*,application/pdf">
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                        <input type="hidden"
                                                                            name="other_competency_certi[]"
                                                                            value="{{ $certificate->cert_path }}">
                                                                        <span class="error fileuploaderror"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div class="row mt-3 competency-row"
                                                            style="border: 2px solid rgb(238, 100, 21); border-radius: 5px; padding: 10px;">
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">{{ __('administration.competency_certificate_name') }}</label>
                                                                    <input type="text" name="other_cert_name[]"
                                                                        class="form-control other_cert_name"
                                                                        placeholder="{{ __('administration.enter_certificate_name') }}">
                                                                    <span class="text-danger other_cert_name_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require">{{ __('common.start_date') }}</label>
                                                                    <input type="date" name="other_cert_start_date[]"
                                                                        class="form-control other_cert_start_date">
                                                                    <span class="text-danger other_cert_start_date_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require">{{ __('common.end_date') }}</label>
                                                                    <input type="date" name="other_cert_end_date[]"
                                                                        class="form-control other_cert_end_date">
                                                                    <span class="text-danger other_cert_end_date_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 mt-2">
                                                                <div class="form-group form-input">
                                                                    <label>{{ __('administration.competency_certificate') }}</label>
                                                                    <div class="fileinput fileinput-new"
                                                                        data-provides="fileinput">
                                                                       <div class="fileinput-preview img-thumbnail d-flex align-items-center justify-content-center text-center"
                                                                            data-trigger="fileinput"
                                                                            style="width: 200px; height: 150px;">
                                                                            <img
                                                                                src="{{ asset('assets/images/photo.png') }}" />
                                                                        </div>
                                                                        <div style="margin-right: 5px;">
                                                                            <span class="btn-file"
                                                                                style="display: inline-block;">
                                                                                <span
                                                                                    class="btn btn-sm btn-primary fileinput-new">{{ __('administration.upload_attachment') }}</span>
                                                                                <span
                                                                                    class="btn btn-sm btn-warning fileinput-exists">{{ __('administration.change') }}</span>
                                                                                <input type="file"
                                                                                    name="other_competency_certi[]"
                                                                                    class="form-control other_competency_certi"
                                                                                    accept="image/*,application/pdf"><br>
                                                                                <span
                                                                                    class="text-danger other_competency_certi_error"
                                                                                    style="font-size: 12px;"></span>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <span class="error fileuploaderror"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row card-bottom d-flex">
                                                <div class="col-12 mt-2 mb-3 text-center">
                                                    <hr>
                                                    <x-button-reset class=""></x-button-reset>
                                                    <x-button-submit></x-button-submit>
                                                </div>
                                            </div>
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
    </div>
    <!-- End::app-content -->
@endsection
@push('script')
    <script type="text/javascript" nonce="projectcab">
        document.addEventListener('click', function(e) {
            const submitBtn = e.target.closest('.submit-buttons');
            if (!submitBtn) return;
            const form = submitBtn.closest('form');
            if (!form || form.id !== 'contractoredit') return;
            e.stopImmediatePropagation();
            e.stopPropagation();
            e.preventDefault();
            $('#contractoredit').trigger('submit');
        }, true);
        document.addEventListener('click', function(e) {
            const submitBtn = e.target.closest('.submit-buttons');
            if (!submitBtn) return;
            const form = submitBtn.closest('form');
            if (!form || form.id !== 'contractoredit') return;
            e.stopImmediatePropagation();
            e.stopPropagation();
        }, false);
        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });
        $(document).on('change', '#cont_nationality', function () {
            let value = $(this).val();
            if (value === 'Other') {
                $('#other_nationality_div').removeClass('d-none');
                if ($('#other_nationality').data('original') === 'Indian') {
                    $('#other_nationality').val('');
                }
                $('#other_nationality').focus();
            } else {
                $('#other_nationality_div').addClass('d-none');
                $('#other_nationality').val('');
            }
        });
        $(document).ready(function() {
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "{{ encryptId($contractor->cont_location) ?? '0' }}";
            var preselectedUnitId = "{{ encryptId($contractor->cont_unit) ?? '0' }}";
            var preselectedDepartmentId = "{{ encryptId($contractor->cont_dept) ?? '0' }}";
            if (initialCompanyId) {
                fetchLocations(initialCompanyId, preselectedLocationId, function() {
                    var cont_location = preselectedLocationId;
                    fetchUnits(cont_location, preselectedUnitId, function() {
                        var cont_unit = preselectedUnitId;
                        fetchDepartments(cont_unit, preselectedDepartmentId);
                    });
                });
            }
            $('#cont_company').on('change', function() {
                var cont_company = $(this).val();
                fetchLocations(cont_company, preselectedLocationId, function() {
                    $('#cont_location').trigger('change');
                });
            });
            $('#cont_location').on('change', function() {
                var cont_location = $(this).val();
                fetchUnits(cont_location, preselectedUnitId, function() {
                    $('#cont_unit').trigger('change');
                });
            });
            $('#cont_unit').on('change', function() {
                var cont_unit = $(this).val();
                fetchDepartments(cont_unit, preselectedDepartmentId, function() {
                    $('#cont_dept').trigger('change');
                });
            });
            function fetchLocations(cont_company, preselectedLocationId, callback) {
                if (cont_company) {
                    $.ajax({
                        url: "{{ admin_url('location/ajax-list/') }}" + cont_company + '/' +
                            preselectedLocationId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_location').empty().append(
                                '<option value="">{{ __('common.select_loc') }}</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedLocationId) ?
                                    'selected' : '';
                                $('#cont_location').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                }
            }
            function fetchUnits(cont_location, preselectedUnitId, callback) {
                if (cont_location) {
                    $.ajax({
                        url: "{{ admin_url('unit/ajax-list/') }}" + cont_location + '/' +
                            preselectedUnitId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedUnitId) ? 'selected' :
                                    '';
                                $('#cont_unit').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                }
            }
            function fetchDepartments(cont_unit, preselectedDepartmentId, callback) {
                if (cont_unit) {
                    $.ajax({
                        url: "{{ admin_url('department/ajax-list/') }}" + cont_unit + '/' +
                            preselectedDepartmentId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_dept').empty().append(
                                '<option value="">{{ __('common.select_dept') }}</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedDepartmentId) ?
                                    'selected' : '';
                                $('#cont_dept').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#cont_dept').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                }
            }
        });
        let count = 1;
        $(document).on('click', '.addMorcerti', function(e) {
            e.preventDefault();
            count++;
            let newFields = `
                <div class="row mt-3 competency-row" style="border: 2px solid rgb(238, 100, 21); border-radius: 5px; padding: 10px;">
                    <div>
                  <a href="javascript:void(0);"
                    class="remove-btn btn btn-danger float-end mr-2 shadow-sm d-flex align-items-center justify-content-center"
                    style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                        <i class="fa fa-minus"></i>
                    </a>
                    <span class="addMorcerti btn btn-primary float-end mr-2 shadow-sm d-flex align-items-center justify-content-center"
                        data-count="${count}"
                        style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                        <i class="fa fa-plus"></i>
                    </span>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group form-input">
                            <label class="form-label require">{{ __('administration.competency_certificate_name') }}</label>
                            <input type="text" name="other_cert_name[]" class="form-control other_cert_name" placeholder="{{ __('administration.enter_certificate_name') }}">
                            <span class="text-danger other_cert_name_error" style="font-size: 12px;"></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group form-input">
                            <label class="form-label require">{{ __('common.start_date') }}</label>
                            <input type="date" name="other_cert_start_date[]" class="form-control other_cert_start_date" id="start_date_${count}">
                            <span class="text-danger other_cert_start_date_error" style="font-size: 12px;"></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group form-input">
                            <label class="form-label require">{{ __('common.end_date') }}</label>
                            <input type="date" name="other_cert_end_date[]" class="form-control other_cert_end_date" id="end_date_${count}">
                            <span class="text-danger other_cert_end_date_error" style="font-size: 12px;"></span>
                        </div>
                    </div>
                    <div class="col-md-4 mt-2">
                        <div class="form-group form-input">
                            <label>{{ __('administration.competency_certificate') }}</label>
                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                <div class="fileinput-preview img-thumbnail d-flex align-items-center justify-content-center text-center" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                </div>
                                <div style="margin-right: 5px;">
                                    <span class="btn-file" style="display: inline-block;">
                                        <span class="btn btn-sm btn-primary fileinput-new">{{ __('administration.upload_attachment') }}</span>
                                        <span class="btn btn-sm btn-warning fileinput-exists">{{ __('administration.change') }}</span>
                                        <input type="file" name="other_competency_certi[]" class="form-control other_competency_certi" accept="image/*,application/pdf"><br>
                                        <span class="text-danger other_competency_certi_error" style="font-size: 12px;"></span>
                                    </span>
                                </div>
                            </div>
                            <span class="error fileuploaderror"></span>
                        </div>
                    </div>
                </div>
            `;
            $('.competency-details').append(newFields);
            $(`#start_date_${count}`).on('change', function() {
                var startDate = new Date($(this).val());
                var endDate = $(`#end_date_${count}`);
                var nextDate = new Date(startDate);
                nextDate.setDate(startDate.getDate() + 1);
                endDate.attr('min', nextDate.toISOString().split('T')[0]);
                endDate.focus();
            });
        });
        $(document).on('click', '.recordDelete', function() {
            var deleteBtn = $(this);
            var id = deleteBtn.data('id');
            var isEmptyRowPresent = false;
            $(".competency-row").each(function() {
                var skillInput = $(this).find(".skill-input");
                if (skillInput.length && skillInput.val().trim() === "") {
                    isEmptyRowPresent = true;
                    return false;
                }
            });
            if (isEmptyRowPresent) {
                Swal.fire({
                    icon: "warning",
                    title: "{{ __('common.warning') }}",
                    text: "{{ __('administration.fill_all_rows_warning') }}",
                    confirmButtonText: "{{ __('common.ok') }}",
                    confirmButtonColor: "#007bff"
                });
                return;
            }
            if ($('.competency-row').length <= 1) {
                Swal.fire({
                    icon: "warning",
                    title: "{{ __('common.warning') }}",
                    text: "{{ __('administration.at_least_one_record') }}",
                    confirmButtonText: "{{ __('common.ok') }}",
                    confirmButtonColor: "#007bff"
                });
                return;
            }
            Swal.fire({
                title: "{{ __('common.are_you_sure') }}",
                text: "{{ __('common.delete_warning') }}",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "{{ __('common.yes') }}",
                cancelButtonText: "{{ __('common.no') }}",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#dc3545"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ admin_url('contractor/deleteone') }}",
                        type: "POST",
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                        },
                        data: {
                            id: id
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "{{ __('common.success') }}",
                                text: "{{ __('administration.contractor_deleted_success') }}",
                                icon: "success",
                                confirmButtonText: "{{ __('common.ok') }}",
                                confirmButtonColor: "#007bff"
                            }).then(() => {
                                deleteBtn.closest('.competency-row').remove();
                            });
                        },
                        error: function(data) {
                            Swal.fire({
                                icon: "error",
                                title: "{{ __('common.error') }}",
                                text: "{{ __('common.something_went_wrong') }}",
                                confirmButtonText: "{{ __('common.ok') }}"
                            });
                        }
                    });
                }
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            const startDateInputs = document.querySelectorAll('.other_cert_start_date, #cert_start_date');
            const endDateInputs = document.querySelectorAll('.other_cert_end_date, #cert_end_date');
            function updateEndDateMin(startInput, endInput) {
                const startDate = new Date(startInput.value);
                if (!isNaN(startDate)) {
                    startDate.setDate(startDate.getDate() + 1);
                    const nextDay = startDate.toISOString().split('T')[0];
                    endInput.setAttribute('min', nextDay);
                    if (new Date(endInput.value) < startDate) {
                        endInput.value = nextDay;
                    }
                }
            }
            function updateAllEndDateMin() {
                startDateInputs.forEach((startInput, index) => {
                    const endInput = endDateInputs[index];
                    if (startInput && endInput) {
                        updateEndDateMin(startInput, endInput);
                    }
                });
            }
            startDateInputs.forEach((startInput, index) => {
                const endInput = endDateInputs[index];
                if (startInput && endInput) {
                    startInput.addEventListener('change', function() {
                        updateEndDateMin(startInput, endInput);
                    });
                }
            });
            updateAllEndDateMin();
        });
        $(document).on('click', '.remove-btn', function(e) {
            e.preventDefault();
            let btn = $(this);
            let row = btn.closest('.competency-row');
            let certId = btn.data('id');
            if ($('.competency-row:visible').length <= 1) {
                Swal.fire({
                    icon: 'warning',
                    title: '{{ __('common.warning') }}',
                    text: '{{ __('administration.at_least_one_record') }}',
                    confirmButtonColor: '#d33'
                });
                return;
            }
            if (!certId) {
                row.remove();
                return;
            }
            Swal.fire({
                title: '{{ __('common.are_you_sure') }}',
                text: "{{ __('administration.delete_certificate_confirm') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('common.yes_delete') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ admin_url('contractor/deleteone') }}",
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: certId
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                row.remove();
                                Swal.fire({
                                    icon: 'success',
                                    title: '{{ __('common.deleted_success_msg') }}',
                                    text: '{{ __('administration.certificate_deleted_success') }}',
                                    confirmButtonColor: '#3085d6'
                                });
                            } else {
                                Swal.fire('{{ __('common.error') }}', '{{ __('administration.unable_delete_certificate') }}', 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('{{ __('common.error') }}', '{{ __('common.something_went_wrong') }}', 'error');
                        }
                    });
                }
            });
        });
        $('#cont_id').on('blur keyup', function() {
            const cont_id = $('#cont_id').val();
            const encryptedId = $('#contractor_id').val();
            let submitButton = $('#submit_button');
            submitButton.prop('disabled', true);
            const field = $(this);
            field.removeClass('invalid-input');
            field.siblings('.error-message').remove();
            if (cont_id !== '') {
                $.ajax({
                    url: '{{ admin_url('contractor/unique') }}',
                    type: 'POST',
                    data: {
                        cont_id: cont_id,
                        id: encryptedId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        console.log(response);
                        if (response === true) {
                            field.removeClass('invalid-input');
                            $('.cont_id_error').text('');
                            submitButton.prop('disabled', false);
                        } else {
                            field.addClass('invalid-input');
                            $('.cont_id_error').text('{{ __('administration.contractor_id_unique') }}');
                            submitButton.prop('disabled', true);
                        }
                    },
                });
            } else {
                field.removeClass('invalid-input');
                field.siblings('.error-message').remove();
            }
        });
        $('#cont_email_id').on('blur keyup', function() {
            const cont_email_id = $('#cont_email_id').val();
            const encryptedId = $('#contractor_id').val();
            let submitButton = $('#submit_button');
            submitButton.prop('disabled', true);
            const field = $(this);
            field.removeClass('invalid-input');
            field.siblings('.error-message').remove();
            if (cont_email_id !== '') {
                $.ajax({
                    url: '{{ admin_url('contractor/unique') }}',
                    type: 'POST',
                    data: {
                        cont_email_id: cont_email_id,
                        id: encryptedId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        console.log(response);
                        if (response === true) {
                            field.removeClass('invalid-input');
                            $('.cont_email_id_error').text('');
                            submitButton.prop('disabled', false);
                        } else {
                            field.addClass('invalid-input');
                            $('.cont_email_id_error').text('{{ __('common.email_uniq') }}');
                            submitButton.prop('disabled', true);
                        }
                    },
                });
            } else {
                field.removeClass('invalid-input');
                field.siblings('.error-message').remove();
            }
        });
        function validateFields(fields) {
            let allValid = true;
            fields.forEach(field => {
                const el = $(field.id);
                if (el.length === 0) return;
                const value = (el.val() || '').trim();
                const $errorElement = $(field.errorClass);
                if (!value) {
                    $errorElement.text(field.message).show();
                    allValid = false;
                } else if (field.minLength && value.length < field.minLength) {
                    $errorElement.text(`${field.message} (minimum ${field.minLength} characters)`).show();
                    allValid = false;
                } else if (field.regex && !field.regex.test(value)) {
                    $errorElement.text(field.regexMessage).show();
                    allValid = false;
                } else if (field.customValidation && !field.customValidation(value)) {
                    $errorElement.text(field.message).show();
                    allValid = false;
                } else if (field.id === '#cont_dob') {
                    const dob = new Date(value);
                    const today = new Date();
                    const minDate = new Date(today.getFullYear() - 18, today.getMonth(), today.getDate());
                    if (dob > minDate) {
                        $errorElement.text('{{ __('administration.dob_min_18_years') }}').show();
                        allValid = false;
                    } else {
                        $errorElement.hide();
                    }
                } else if (field.minLength && /^[^a-zA-Z]/.test(value) && !field.isNumeric) {
                    $errorElement.text(`${field.message} must start with a character`).show();
                    allValid = false;
                } else if (field.isNumeric && /^[^0-9]/.test(value)) {
                    $errorElement.text(`${field.message} must start with a number`).show();
                    allValid = false;
                } else {
                    $errorElement.hide();
                }
            });
            return allValid;
        }
        function validateFieldGroup(selector, errorMessage) {
            let isValid = true;
            $(selector).each(function() {
                let field = $(this);
                let errorSpan = field.closest('.form-group').find('.text-danger');
                errorSpan.text('');
                field.removeClass('invalid-input');
                if (field.val().trim() === '') {
                    errorSpan.text(errorMessage);
                    field.addClass('invalid-input');
                    isValid = false;
                }
            });
            return isValid;
        }
        function validateEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        function remoteValidate(field) {
            let requestData = {};
            Object.keys(field.remote.data).forEach(key => {
                requestData[key] =
                    typeof field.remote.data[key] === 'function' ?
                    field.remote.data[key]() :
                    field.remote.data[key];
            });
            return $.ajax({
                url: field.remote.url,
                type: field.remote.type,
                data: requestData
            }).then(response => {
                const element = $(field.id);
                const errorElement = $(field.errorClass);
                if (response !== true) {
                    errorElement.text('{{ __('common.field_required') }}').show();
                    element.addClass('invalid-input');
                    return false;
                }
                errorElement.text('').hide();
                element.removeClass('invalid-input');
                return true;
            }).catch(() => {
                const element = $(field.id);
                const errorElement = $(field.errorClass);
                errorElement.text('{{ __('common.something_went_wrong') }}').show();
                element.addClass('invalid-input');
                return false;
            });
        }
        const today = new Date();
        const minDate = new Date(today.getFullYear() - 18, today.getMonth(), today.getDate());
        const formattedDate = minDate.toISOString().split('T')[0];
        $('#cont_dob').attr('max', formattedDate);
        $('#contractoredit').on('submit', function(e) {
            e.preventDefault();
            let valid = true;
            const fields = [{
                    id: '#cont_id',
                    errorClass: '.cont_id_error',
                    message: '{{ __('administration.contractor_id_required') }}',
                    regex: /^\d{3,}$/,
                    regexMessage: '{{ __('administration.contractor_id_min_3_digits') }}',
                    isNumeric: true
                },
                {
                    id: '#cont_name',
                    errorClass: '.cont_name_error',
                    message: '{{ __('administration.contractor_name_required') }}',
                    minLength: 3
                },
                {
                    id: '#cont_gender',
                    errorClass: '.cont_gender_error',
                    message: '{{ __('administration.gender_required') }}'
                },
                {
                    id: '#cont_dob',
                    errorClass: '.cont_dob_error',
                    message: '{{ __('administration.dob_required') }}'
                },
                {
                    id: '#cont_email_id',
                    errorClass: '.cont_email_id_error',
                    message: '{{ __('common.email_req') }}',
                    customValidation: validateEmail
                },
                {
                    id: '#cont_phone_no',
                    errorClass: '.cont_phone_no_error',
                    message: '{{ __('common.ph_num_req') }}',
                    regex: /^\d{10}$/,
                    regexMessage: '{{ __('common.ph_num_digits') }}',
                    isNumeric: true
                },
                {
                    id: '#cont_special',
                    errorClass: '.cont_special_error',
                    message: '{{ __('administration.specialization_required') }}',
                    minLength: 3
                },
                {
                    id: '#cont_designation',
                    errorClass: '.cont_designation_error',
                    message: '{{ __('administration.designation_required') }}',
                    minLength: 3
                },
                {
                    id: '#cont_id_type',
                    errorClass: '.cont_id_type_error',
                    message: '{{ __('administration.id_type_required') }}'
                },
                {
                    id: '#cont_id_number',
                    errorClass: '.cont_id_number_error',
                    message: '{{ __('administration.id_number_required') }}',
                    minLength: 6
                },
                {
                    id: '#cont_address',
                    errorClass: '.cont_address_error',
                    message: '{{ __('administration.address_required') }}',
                    minLength: 3
                },
                {
                    id: '#cont_city',
                    errorClass: '.cont_city_error',
                    message: '{{ __('administration.city_required') }}',
                    minLength: 3
                },
                {
                    id: '#cont_country',
                    errorClass: '.cont_country_error',
                    message: '{{ __('administration.country_required') }}',
                    minLength: 3
                },
                {
                    id: '#cont_postal_code',
                    errorClass: '.cont_postal_code_error',
                    message: '{{ __('administration.postal_code_required') }}',
                    regex: /^\d{5,}$/,
                    regexMessage: '{{ __('administration.postal_code_min_5_digits') }}',
                    isNumeric: true
                },
                {
                    id: '#cont_nationality',
                    errorClass: '.cont_nationality_error',
                    message: '{{ __('administration.nationality_required') }}'
                },
                {
                    id: '#cont_company',
                    errorClass: '.cont_company_error',
                    message: '{{ __('administration.company_required') }}'
                },
                {
                    id: '#cont_location',
                    errorClass: '.cont_location_error',
                    message: '{{ __('administration.location_required') }}'
                },
                {
                    id: '#cont_unit',
                    errorClass: '.cont_unit_error',
                    message: '{{ __('administration.unit_required') }}'
                },
                {
                    id: '#cont_dept',
                    errorClass: '.cont_dept_error',
                    message: '{{ __('administration.department_required') }}'
                },
                {
                    id: '#cert_name',
                    errorClass: '.cert_name_error',
                    message: '{{ __('administration.cert_name_required') }}',
                    minLength: 3
                },
                {
                    id: '#cert_start_date',
                    errorClass: '.cert_start_date_error',
                    message: '{{ __('administration.cert_start_date_required') }}'
                },
                {
                    id: '#cert_end_date',
                    errorClass: '.cert_end_date_error',
                    message: '{{ __('administration.cert_end_date_required') }}'
                },
                {
                    id: '#cert_status',
                    errorClass: '.cert_status_error',
                    message: '{{ __('administration.cert_status_required') }}'
                }
            ];
            if ($('#cont_nationality').val() === 'Other') {
                fields.push({
                    id: '#other_nationality',
                    errorClass: '.other_nationality_error',
                    message: '{{ __('administration.nationality_required') }}',
                    minLength: 2
                });
            }
            if (!validateFields(fields)) valid = false;
            if (!validateFieldGroup('.cert_start_date', '{{ __('administration.cert_start_date_required') }}')) valid = false;
            if (!validateFieldGroup('.cert_end_date', '{{ __('administration.cert_end_date_required') }}')) valid = false;
            if (!validateFieldGroup('.other_cert_name', '{{ __('administration.cert_name_required') }}')) valid = false;
            if (!validateFieldGroup('.other_cert_start_date', '{{ __('administration.cert_start_date_required') }}')) valid = false;
            if (!validateFieldGroup('.other_cert_end_date', '{{ __('administration.cert_end_date_required') }}')) valid = false;
            if (!validateFieldGroup('.other_competency_certi', '{{ __('administration.competency_certi_required') }}')) valid = false;
            const remoteFields = [{
                    id: '#cont_id',
                    errorClass: '.cont_id_error',
                    remote: {
                        url: '{{ admin_url('contractor/unique') }}',
                        type: 'post',
                        data: {
                            cont_id: function() {
                                return $('#cont_id').val();
                            },
                            id: function() {
                                return $('#contractor_id').val();
                            },
                            _token: '{{ csrf_token() }}'
                        }
                    }
                },
                {
                    id: '#cont_email_id',
                    errorClass: '.cont_email_id_error',
                    remote: {
                        url: '{{ admin_url('contractor/unique') }}',
                        type: 'post',
                        data: {
                            cont_email_id: function() {
                                return $('#cont_email_id').val();
                            },
                            id: function() {
                                return $('#contractor_id').val();
                            },
                            _token: '{{ csrf_token() }}'
                        }
                    }
                }
            ];
            console.log("cont_id value:", $('#cont_id').val());
            console.log("email_id value:", $('#cont_email_id').val());
            if (!valid) {
                console.log("Local validation failed.");
                return;
            }
            const remotePromises = remoteFields.map(field => remoteValidate(field));
            Promise.all(remotePromises).then(results => {
                const contIdValid = results[0];
                const emailValid = results[1];
                if (!contIdValid || !emailValid) {
                    valid = false;
                }
                if (valid) {
                    Swal.fire({
                        title: '{{ __('common.are_you_sure') }}',
                        text: "{{ __('common.submit_confirm_msg') }}",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#0cac1a',
                        cancelButtonColor: '#d33',
                        confirmButtonText: '{{ __('common.yes') }}',
                        cancelButtonText: '{{ __('common.no') }}'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#contractoredit')[0].submit();
                        }
                    });
                } else {
                    console.log("Form validation failed.");
                }
            });
        });
    </script>
@endpush