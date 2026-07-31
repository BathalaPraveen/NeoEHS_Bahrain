@extends('admin.layouts.layout')
@section('title', __('ptw.edit_night_permit'))
@section('pageurl', admin_url('ptw/night_work_permit_list'))
@section('content')
    <style>
        .invalid-input {
            border: 1px solid red;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
        }

        .btn-info {
            border-radius: 7px;
            color: white;
            background-color: rgb(10, 108, 255);
        }

        .btn-info:hover {
            color: white;
            background-color: rgb(10, 108, 255);
        }

        .btn-info:focus {
            color: white;
            background-color: rgb(10, 108, 255);
        }

        /* TABLE HEADER COLOR */
        .risk-table thead {
            background-color: #2C4F82;
            color: #fff;
        }

        /* UPLOAD ICON */
        .upload-icon {
            font-size: 18px;
            cursor: pointer;
        }

        /* MODAL HEADER */
        /* .modal-header {
                background-color: #2C4F82;
                color: #fff;
            } */

        /* CLOSE BUTTON */
        /* .btn-close-custom {
                background: none;
                border: none;
                font-size: 20px;
                color: #fff;
            } */

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #2C4F82;
            padding: 12px 16px;
        }

        .btn-close-custom {
            border: 1px solid #ced4da;
            background: #fff;
            color: #333;
            width: 32px;
            height: 32px;
            border-radius: 6px;
            font-size: 18px;
            line-height: 28px;
            text-align: center;
            cursor: pointer;
            margin-left: 10px;
            /* gap from title */
        }

        .btn-close-custom:hover {
            background: #dc3545;
            color: #fff;
            border-color: #dc3545;
        }

        /* EVIDENCE CARD */
        .evidence-card {
            background: #f8f9fa;
            border-radius: 6px;
            padding: 10px;
        }

        .evidence-preview {
            height: 150px;
            background: #e9ecef;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-preview {
            text-align: center;
            color: #999;
        }

        .empty-preview i {
            font-size: 40px;
        }

        .delete-btn {
            background: none;
            border: none;
            color: #dc3545;
            font-size: 16px;
            cursor: pointer;
        }

        /* ADD MORE BUTTON */
        .add-more {
            position: absolute;
            right: 15px;
            top: 12px;
        }

        .doc-preview {
            width: 100%;
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .doc-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .form-group .text-danger {
            display: block;
            font-size: 12px;
        }

        .doc-card {
            position: relative;
            overflow: visible !important;
        }

        .fileinput-preview {
            overflow: visible !important;
        }

        .recordDelete_other,
        .removeCertinew {
            z-index: 9999 !important;
            background: #fff;
            padding: 4px;
            border-radius: 50%;
        }
    </style>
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
                            <li class="breadcrumb-item">{{ __('ptw.ptw') }}</li>
                            <li class="breadcrumb-item active"><a
                                    href="{{ admin_url('ptw/night_work_permit_list') }}">{{ __('ptw.night_permit_list') }}</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('ptw.edit_night_permit') }}</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">

                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('ptw.edit_night_permit') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('ptw/night_work_permit_list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="Night_Edit" novalidate method="POST" action="{{ admin_url('ptw/night/update') }}"
                                    autocomplete="off" enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('common.basic_detail') }}</h5>
                                        </div>
                                        <input type="hidden" name="ptw_id" id="ptw_id"
                                            value="{{ $ptw_night_main->id }}">
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('common.reporter_name') }}</label>
                                                <input type="text" readonly name="reporter_id" id='reporter_id'
                                                    class="form-control" value="{{ $username }}">
                                            </div>
                                            <input type="hidden" id="user_id" name="user_id"
                                                value="{{ $user_id }}">

                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('common.des_name') }}</label>
                                                <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                    class="form-control" value="{{ $Designation }}">
                                                <input type="hidden" id="designation_id" name="designation_id"
                                                    value="{{ $user->designation_id }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('common.created_date_time') }}</label>
                                                <input type="text" readonly name="reported_date" id='reported_date'
                                                    class="form-control"
                                                    value="{{ Displaydatetimeformat($currentDateTime) }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('common.operating_management_details') }}</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.company_name') }}</label>
                                                <select name="cont_company" id="cont_company" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_comp') }}</option>
                                                    @foreach ($companyList as $list)
                                                        <option value="{{ encryptId($list->id) }}"
                                                            @if ($ptw_night_main->ptw_comp_id == $list->id) selected @endif>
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
                                                <label class="form-label require">{{ __('common.loc_name') }}</label>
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
                                                <label class="form-label require">{{ __('common.unit_name') }}</label>
                                                <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_unit') }}</option>
                                                </select>
                                                <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.dept_name') }}</label>
                                                <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_dept') }}</option>
                                                </select>
                                                <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('ptw.label_project') }}</label>
                                                <select name="project_id" id="project_id" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('ptw.select_project') }}</option>
                                                    @foreach ($projectList as $project)
                                                        <option value="{{ encryptId($project->id) }}"
                                                            @if ($ptw_night_main->ptw_project_id == $project->id) selected @endif>
                                                            {{ $project->project_name }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger cont_project_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label
                                                    class="form-label require">{{ __('ptw.label_specific_area') }}</label>
                                                <input type="text" name="specific_area" id='specific_area'
                                                    class="form-control"
                                                    placeholder="{{ __('ptw.placeholder_specific_area') }}"
                                                    value = "{{ $ptw_night_main->ptw_exact_location }}">
                                                <span class="text-danger specific_area_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label
                                                    class="form-label require">{{ __('ptw.label_approved_by') }}</label>
                                                <select name="approved_by[]" id="approved_by"
                                                    class="form-control select2" multiple style="width: 100%">
                                                </select>
                                                <span class="text-danger approved_by_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('ptw.permit_details') }}</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label
                                                    class="form-label require">{{ __('ptw.label_date_of_permit') }}</label>
                                                <input type="text" name ="ptw_date" id="ptw_date"
                                                    class="form-control"
                                                    value="{{ $ptw_night_main->ptw_date ? Displaydateformat($ptw_night_main->ptw_date) : '' }}">
                                                <span class="text-danger ptw_date_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('ptw.label_valid_from') }}</label>
                                                <input type="text" name ="fromtime" id="fromtime"
                                                    class="form-control"
                                                    value="{{ substr($ptw_night_main->ptw_valid_from, 0, 5) }}">
                                                <span class="text-danger fromtime_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('ptw.label_valid_to') }}</label>
                                                <input type="text" name ="totime" id="totime" class="form-control"
                                                    value="{{ substr($ptw_night_main->ptw_valid_to, 0, 5) }}">
                                                <span class="text-danger totime_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('ptw.label_permit_work_desc') }}</label>
                                                <textarea name="permit_desc" id="permit_desc">{{ $ptw_night_main->ptw_desc }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label
                                                    class="form-label require">{{ __('ptw.label_name_of_safety_sup') }}</label>
                                                <select name="safety_sup_id" id="safety_sup_id"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">{{ __('ptw.select_safety_supervisor') }}
                                                    </option>
                                                    @foreach ($employeelist as $employee)
                                                        <option value="{{ encryptId($employee->user_id) }}"
                                                            @if ($ptw_night_main->ptw_safety_sup_id == $employee->user_id) selected @endif>
                                                            {{ $employee->emp_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger safety_sup_id_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label
                                                    class="form-label require">{{ __('ptw.label_electrician') }}</label>
                                                <select name="electrician_id" id="electrician_id"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">{{ __('ptw.select_electrician') }}</option>
                                                    @foreach ($employeelist as $employee)
                                                        <option value="{{ encryptId($employee->user_id) }}"
                                                            @if ($ptw_night_main->ptw_electrician_id == $employee->user_id) selected @endif>
                                                            {{ $employee->emp_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger electrician_id_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label
                                                    class="form-label require">{{ __('ptw.label_name_of_project_eng') }}</label>
                                                <select name="project_eng_id" id="project_eng_id"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">{{ __('ptw.select_project_engineer') }}
                                                    </option>
                                                    @foreach ($employeelist as $employee)
                                                        <option value="{{ encryptId($employee->user_id) }}"
                                                            @if ($ptw_night_main->ptw_project_eng_id == $employee->user_id) selected @endif>
                                                            {{ $employee->emp_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger project_eng_id_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>

                                        <div class="col-md-12 card">
                                            <div class="workerWrapper" id="workerWrapper">

                                                @if ($items->count() > 0)

                                                    @foreach ($items as $index => $item)
                                                        <div class="row mt-3 workerDetailsRow">

                                                            <input type="hidden"
                                                                name="work[{{ $index }}][work_edit_id]"
                                                                value="{{ $item->id }}">

                                                            <div class="col-md-12 d-flex justify-content-end mb-2">
                                                                <span class="btn btn-sm btn-success addMoreWorker">
                                                                    <i class="fa fa-plus-square"></i>
                                                                    {{ __('common.add_more') }}
                                                                </span>

                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger removeWorker ms-2">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label
                                                                    class="form-label require">{{ __('ptw.label_work_activity_night') }}</label>
                                                                <textarea name="work[{{ $index }}][work_activity]" class="form-control"
                                                                    placeholder="{{ __('ptw.placeholder_work_activity') }}">{{ $item->ptw_work_activity }}</textarea>
                                                            </div>

                                                            <div class="col-md-2">
                                                                <label
                                                                    class="form-label require">{{ __('ptw.label_skilled_workers') }}</label>
                                                                <input type="number"
                                                                    name="work[{{ $index }}][skilled_workers]"
                                                                    class="form-control"
                                                                    value="{{ $item->ptw_skilled_workers }}"
                                                                    min="0">
                                                            </div>

                                                            <div class="col-md-2">
                                                                <label
                                                                    class="form-label require">{{ __('ptw.label_unskilled_workers') }}</label>
                                                                <input type="number"
                                                                    name="work[{{ $index }}][unskilled_workers]"
                                                                    class="form-control"
                                                                    value="{{ $item->ptw_unskilled_workers }}"
                                                                    min="0">
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label
                                                                    class="form-label require">{{ __('ptw.label_foreman_contractor_name') }}</label>
                                                                <input type="text"
                                                                    name="work[{{ $index }}][foreman_name]"
                                                                    class="form-control"
                                                                    value="{{ $item->ptw_foreman_name }}">
                                                            </div>

                                                        </div>
                                                        <hr>
                                                    @endforeach
                                                @else
                                                    {{-- If no records, show one empty row --}}

                                                    <div class="row mt-3 workerDetailsRow">

                                                        <div class="col-md-12 d-flex justify-content-end mb-2">
                                                            <span class="btn btn-sm btn-success addMoreWorker">
                                                                <i class="fa fa-plus-square"></i>
                                                                {{ __('common.add_more') }}
                                                            </span>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <label
                                                                class="form-label require">{{ __('ptw.label_work_activity_night') }}</label>
                                                            <textarea name="work[0][work_activity]" class="form-control"
                                                                placeholder="{{ __('ptw.placeholder_work_activity') }}"></textarea>
                                                        </div>

                                                        <div class="col-md-2">
                                                            <label
                                                                class="form-label require">{{ __('ptw.label_skilled_workers') }}</label>
                                                            <input type="number" name="work[0][skilled_workers]"
                                                                class="form-control" min="0">
                                                        </div>

                                                        <div class="col-md-2">
                                                            <label
                                                                class="form-label require">{{ __('ptw.label_unskilled_workers') }}</label>
                                                            <input type="number" name="work[0][unskilled_workers]"
                                                                class="form-control" min="0">
                                                        </div>

                                                        <div class="col-md-4">
                                                            <label
                                                                class="form-label require">{{ __('ptw.label_foreman_contractor_name') }}</label>
                                                            <input type="text" name="work[0][foreman_name]"
                                                                class="form-control">
                                                        </div>

                                                    </div>

                                                @endif

                                            </div>
                                        </div>


                                        <div class="col-sm-4 m-t-10">
                                            <div class="form-group">
                                                <label
                                                    class="form-label require">{{ __('ptw.label_sufficient_lighting') }}</label>
                                                <div class="radio-group">
                                                    <label class="radio-inline">
                                                        <input type="radio" style="margin-right: 3px;"
                                                            name="sufficient_lighting" value="1"
                                                            {{ $ptw_night_main->ptw_sufficient_lighting == '1' ? 'checked' : '' }}>
                                                        {{ __('common.yes') }}
                                                    </label>

                                                    <label class="radio-inline" style="margin-left: 10px;">
                                                        <input type="radio" style="margin-right: 3px;"
                                                            name="sufficient_lighting" value="2"
                                                            {{ $ptw_night_main->ptw_sufficient_lighting == '2' ? 'checked' : '' }}>
                                                        {{ __('common.no') }}
                                                    </label>
                                                    <span class="text-danger sufficient_lighting_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 m-t-10">
                                            <div class="form-group">
                                                <label
                                                    class="form-label require">{{ __('ptw.label_area_cleaned') }}</label>
                                                <div class="radio-group">
                                                    <label class="radio-inline">
                                                        <input type="radio" style="margin-right: 3px;"
                                                            name="area_cleaned" value="1"
                                                            {{ $ptw_night_main->ptw_area_cleaned == '1' ? 'checked' : '' }}>
                                                        {{ __('common.yes') }}
                                                    </label>

                                                    <label class="radio-inline" style="margin-left: 10px;">
                                                        <input type="radio" style="margin-right: 3px;"
                                                            name="area_cleaned" value="2"
                                                            {{ $ptw_night_main->ptw_area_cleaned == '2' ? 'checked' : '' }}>
                                                        {{ __('common.no') }}
                                                    </label>
                                                    <span class="text-danger area_cleaned_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 m-t-10">
                                            <div class="form-group">
                                                <label
                                                    class="form-label require">{{ __('ptw.label_emergency_vehicle') }}</label>
                                                <div class="radio-group">
                                                    <label class="radio-inline">
                                                        <input type="radio" name="emergency_vehicle"
                                                            id="emergency_vehicle_yes" value="1"
                                                            {{ $ptw_night_main->ptw_emergency_vehicle == '1' ? 'checked' : '' }}>
                                                        {{ __('common.yes') }}
                                                    </label>

                                                    <label class="radio-inline" style="margin-left: 10px;">
                                                        <input type="radio" name="emergency_vehicle"
                                                            id="emergency_vehicle_no" value="2"
                                                            {{ $ptw_night_main->ptw_emergency_vehicle == '2' ? 'checked' : '' }}>
                                                        {{ __('common.no') }}
                                                    </label>
                                                    <span class="text-danger emergency_vehicle_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 m-t-10" id="vehicle_number_field">
                                            <div class="form-group">
                                                <label class="form-label require">{{ __('ptw.label_vehicle_no') }}</label>
                                                <input type="text" name="vehicle_number" class="form-control"
                                                    value="{{ $ptw_night_main->ptw_vehicle_number }}"
                                                    placeholder="{{ __('ptw.placeholder_vehicle_number') }}">
                                            </div>
                                            <span class="text-danger vehicle_number_error"
                                                style="font-size: 12px;"></span>
                                        </div>

                                        <!-- Driver Contact -->
                                        <div class="col-sm-4 m-t-10" id="driver_contact_field">
                                            <div class="form-group">
                                                <label
                                                    class="form-label require">{{ __('ptw.label_emergency_driver_contact') }}</label>
                                                <input type="text" name="driver_contact" class="form-control"
                                                    value="{{ $ptw_night_main->ptw_driver_contact }}"
                                                    placeholder="{{ __('ptw.placeholder_contact_number') }}">
                                            </div>
                                            <span class="text-danger driver_contact_error"
                                                style="font-size: 12px;"></span>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('ptw.hira') }}</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label
                                                    class="form-label require">{{ __('ptw.label_hira_number') }}</label>
                                                <select name="ptw_hira[]" id="ptw_hira" class="form-control select2"
                                                    multiple style="width: 100%">
                                                    <option value="" disabled>{{ __('ptw.select_hira_number') }}
                                                    </option>
                                                    @php
                                                        $selectedHira = explode(',', $ptw_night_main->ptw_hira);
                                                    @endphp

                                                    @foreach ($ptw_hira as $hira)
                                                        <option value="{{ encryptId($hira->id) }}"
                                                            {{ in_array((string) $hira->id, $selectedHira) ? 'selected' : '' }}>
                                                            {{ $hira->hira }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger cont_project_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('ptw.work_location_document_upload') }}</h5>
                                        </div>
                                        <div class="form-group form-input">

                                            <div class="fileinput {{ !empty($ptw_night_img_work) ? 'fileinput-exists' : 'fileinput-new' }} mb-0"
                                                data-provides="fileinput">
                                                {{-- PREVIEW --}}
                                                <div class="fileinput-preview img-thumbnail" data-trigger="fileinput"
                                                    style="width:200px; height:150px;">
                                                    @if (!empty($ptw_night_img_work))
                                                        @php
                                                            $filePath = asset($ptw_night_img_work->ptw_pre_file_path);
                                                            $ext = strtolower(
                                                                pathinfo(
                                                                    $ptw_night_img_work->ptw_pre_filename,
                                                                    PATHINFO_EXTENSION,
                                                                ),
                                                            );
                                                        @endphp

                                                        @if (in_array($ext, ['jpg', 'jpeg', 'png']))
                                                            <img src="{{ $filePath }}"
                                                                style="width:100%;height:100%;object-fit:contain;">
                                                        @else
                                                            <div class="empty-preview text-center">
                                                                <i class="fas fa-file-alt fa-3x"></i>
                                                                <p>{{ $ptw_night_img_work->ptw_pre_filename }}</p>
                                                            </div>
                                                        @endif
                                                    @else
                                                        <img src="{{ asset('assets/images/photo.png') }}">
                                                    @endif
                                                </div>
                                                {{-- BUTTONS --}}
                                                <div style="margin-right:5px;">
                                                    <span class="btn-file">
                                                        <span class="btn btn-sm btn-primary fileinput-new">
                                                            {{ __('common.upload_attachment') }}
                                                        </span>
                                                        <span class="btn btn-sm btn-warning fileinput-exists">
                                                            {{ __('common.change_img') }}
                                                        </span>
                                                        <input type="file" name="work_loc_doc[]"
                                                            class="form-control other_competency_certi"
                                                            accept="image/*,application/pdf">
                                                    </span>
                                                    {{-- KEEP OLD ID --}}
                                                    @if (!empty($ptw_night_img_work))
                                                        <input type="hidden" name="work_loc_doc_id"
                                                            value="{{ $ptw_night_img_work->id }}">
                                                    @endif

                                                    <p class="mini-txt mt-1">
                                                        {{ __('common.doc_limit') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">

                                        <div class="container-bg p-9 d-flex justify-content-between align-items-center">
                                            <h5>{{ __('ptw.other_document_upload') }}</h5>

                                            <button type="button" class="btn btn-sm btn-success addMorcerti">
                                                <i class="fa fa-plus-square"></i> {{ __('common.add_more') }}
                                            </button>
                                        </div>

                                        <div class="row competency-details mt-2">

                                            {{-- ================= EXISTING FILES ================= --}}
                                            @forelse ($ptw_night_img_oth as $doc)
                                                @php
                                                    $filePath = asset($doc->ptw_pre_file_path);
                                                    $ext = strtolower(
                                                        pathinfo($doc->ptw_pre_filename, PATHINFO_EXTENSION),
                                                    );
                                                @endphp

                                                <div class="col-md-4 col-sm-6 col-12 doc-card position-relative">
                                                    <div class="fileinput fileinput-exists mb-0"
                                                        data-provides="fileinput">
                                                        <span class="float-left recordDelete_other" title="Delete"
                                                            data-id="{{ $doc->id }}"><i
                                                                class="fa-solid fa-trash"></i></span>
                                                        {{-- PREVIEW --}}
                                                        <div class="fileinput-preview img-thumbnail doc-preview"
                                                            data-trigger="fileinput">

                                                            @if (in_array($ext, ['jpg', 'jpeg', 'png']))
                                                                <img src="{{ $filePath }}"
                                                                    style="max-width:100%;max-height:100%;object-fit:contain;">
                                                            @else
                                                                <div class="empty-preview text-center">
                                                                    <i class="fas fa-file-alt fa-3x"></i>
                                                                    <p>{{ $doc->ptw_pre_filename }}</p>
                                                                </div>
                                                            @endif

                                                        </div>

                                                        {{-- BUTTONS --}}
                                                        <div class="text-center mt-2">
                                                            <span class="btn-file">
                                                                <span class="btn btn-sm btn-primary fileinput-new">
                                                                    {{ __('common.upload_attachment') }}
                                                                </span>
                                                                <span class="btn btn-sm btn-warning fileinput-exists">
                                                                    {{ __('common.change_img') }}
                                                                </span>

                                                                <input type="file" name="other_doc[]"
                                                                    class="form-control other_competency_certi"
                                                                    accept="image/*,application/pdf">
                                                            </span>

                                                            {{-- KEEP OLD ID --}}
                                                            <input type="hidden" name="other_doc_id[]"
                                                                value="{{ $doc->id }}">

                                                            <p class="mini-txt mt-1">
                                                                {{ __('common.doc_limit') }}
                                                            </p>
                                                        </div>

                                                    </div>
                                                </div>

                                            @empty


                                                {{-- ================= DEFAULT EMPTY CARD ================= --}}
                                                <div class="col-md-4 col-sm-6 col-12 doc-card position-relative">

                                                    <div class="fileinput fileinput-new mb-0" data-provides="fileinput">

                                                        <div class="fileinput-preview img-thumbnail doc-preview"
                                                            data-trigger="fileinput">
                                                            <img src="{{ asset('assets/images/photo.png') }}">
                                                        </div>

                                                        <div class="text-center mt-2">
                                                            <span class="btn-file">
                                                                <span class="btn btn-sm btn-primary fileinput-new">
                                                                    {{ __('common.upload_attachment') }}
                                                                </span>
                                                                <span class="btn btn-sm btn-warning fileinput-exists">
                                                                    {{ __('common.change_img') }}
                                                                </span>

                                                                <input type="file" name="other_doc[]"
                                                                    class="form-control other_competency_certi"
                                                                    accept="image/*,application/pdf">
                                                            </span>

                                                            <p class="mini-txt mt-1">
                                                                {{ __('common.doc_limit') }}
                                                            </p>
                                                        </div>

                                                    </div>
                                                </div>
                                            @endforelse

                                        </div>
                                    </div>


                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-center">
                                            <hr>
                                            <button type="button" id="submitBtn" class="btn btn-primary">
                                                {{ __('common.submit') }}
                                            </button>
                                            @if ($ptw_night_main->ptw_app_status == 0)
                                                <button type="button" id="draftBtn" class="btn btn-info">
                                                    {{ __('common.draft') }}
                                                </button>
                                            @endif
                                            <input type="hidden" name="action_type" id="action_type" value="1">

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
@stop
@push('script')
    <script type="text/javascript" nonce="projectcab">
        CKEDITOR.replace('permit_desc', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor']
                }
            ]
        });

        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });

            const today = new Date();
            $('#ptw_date').datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy',
                endDate: today,
                todayHighlight: true
            });
            $('#fromtime ,#totime').clockpicker({
                autoclose: true,
                donetext: "{{ __('common.done') }}",
            });
            $('#fromtime').on('change', function() {
                var from = $('#fromtime').val();
                var to = $('#totime').val();

                if (to != '') {

                    var fromTime = convertToMinutes(from);
                    var toTime = convertToMinutes(to);

                    if (toTime < fromTime) {
                        $('.totime_error').text("{{ __('ptw.val_valid_to_greater') }}");
                        $('#totime').val('');
                    } else {
                        $('.totime_error').text('');
                    }
                }
            });

            $('#totime').on('change', function() {

                var from = $('#fromtime').val();
                var to = $('#totime').val();

                if (from != '') {

                    var fromTime = convertToMinutes(from);
                    var toTime = convertToMinutes(to);

                    if (toTime < fromTime) {
                        $('.totime_error').text("{{ __('ptw.val_valid_to_greater') }}");
                        $('#totime').val('');
                    } else {
                        $('.totime_error').text('');
                    }
                }
            });

            function convertToMinutes(time) {
                var parts = time.split(':');
                return parseInt(parts[0]) * 60 + parseInt(parts[1]);
            }

            $(document).on('change', '.start_date', function() {
                var startDate = $(this).val();

                var endDateInput = $(this).closest('.row').find('.end_date');
                endDateInput.attr('min', startDate);
                endDateInput.val(startDate);
            });
            $('#Night_Edit').validate({
                ignore: [
                    '.risk-table select',
                    '.risk-table textarea',
                    '.risk-table input',
                    '.evidence-input',
                    '.other_competency_certi:not(.required-file)'
                ],

                rules: {
                    cont_company: {
                        required: true
                    },
                    cont_unit: {
                        required: true
                    },
                    cont_location: {
                        required: true
                    },
                    cont_dept: {
                        required: true
                    },
                    project_id: {
                        required: true
                    },
                    specific_area: {
                        required: true,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    ptw_date: {
                        required: true
                    },
                    fromtime: {
                        required: true,
                        pattern: /^([01]\d|2[0-3]):([0-5]\d)$/,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    totime: {
                        required: true,
                        pattern: /^([01]\d|2[0-3]):([0-5]\d)$/,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    safety_sup_id: {
                        required: true
                    },
                    electrician_id: {
                        required: true
                    },
                    project_eng_id: {
                        required: true
                    },
                    sufficient_lighting: {
                        required: true
                    },
                    area_cleaned: {
                        required: true
                    },
                    emergency_vehicle: {
                        required: true
                    },
                    vehicle_number: {
                        required: true
                    },
                    driver_contact: {
                        required: true
                    },
                    "approved_by[]": {
                        required: true
                    },
                    "ptw_hira[]": {
                        required: true
                    },
                },

                messages: {
                    cont_company: "{{ __('ptw.val_company_required') }}",
                    cont_unit: "{{ __('ptw.val_unit_required') }}",
                    cont_location: "{{ __('ptw.val_location_required') }}",
                    cont_dept: "{{ __('ptw.val_department_required') }}",
                    specific_area: "{{ __('ptw.val_specific_area_required') }}",
                    project_id: "{{ __('ptw.val_project_required') }}",
                    ptw_date: "{{ __('ptw.val_date_of_permit_required') }}",
                    fromtime: "{{ __('ptw.val_valid_from_required') }}",
                    safety_sup_id: "{{ __('ptw.val_safety_supervisor_required') }}",
                    electrician_id: "{{ __('ptw.val_electrician_required') }}",
                    project_eng_id: "{{ __('ptw.val_project_engineer_required') }}",
                    sufficient_lighting: "{{ __('ptw.val_sufficient_lighting_required') }}",
                    area_cleaned: "{{ __('ptw.val_area_cleaned_required') }}",
                    emergency_vehicle: "{{ __('ptw.val_emergency_vehicle_required') }}",
                    vehicle_number: "{{ __('ptw.val_vehicle_number_required') }}",
                    driver_contact: "{{ __('ptw.val_driver_contact_required') }}",
                    "approved_by[]": "{{ __('ptw.val_approved_by_required') }}",
                    "ptw_hira[]": "{{ __('ptw.val_hira_select_required') }}",
                },

                errorElement: 'span',
                errorClass: 'text-danger',

                errorPlacement: function(error, element) {
                    error.addClass('text-danger mt-1');

                    // ✅ WORK LOCATION FILE (SPECIAL CASE)
                    if (element.attr('name') === 'work_loc_doc[]') {
                        error.appendTo(element.closest('.form-group'));
                    }

                    // ✅ SELECT2
                    else if (element.hasClass('select2')) {
                        error.appendTo(element.closest('.form-input'));
                    }

                    // ✅ OTHER FILE INPUTS
                    else if (element.attr('type') === 'file') {
                        error.appendTo(element.closest('.form-input'));
                    } else if (element.closest('.workerDetailsRow').length) {
                        error.insertAfter(element); // ✅ Show below input
                    }

                    // RADIO BUTTONS
                    else if (element.attr('type') === 'radio') {
                        error.appendTo(element.closest('.radio-group'));
                    } else {
                        error.insertAfter(element);
                    }
                },

                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },

                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    for (instance in CKEDITOR.instances) {
                        CKEDITOR.instances[instance].updateElement();
                    }
                    form.submit();
                }
            });

            /* ================= SUBMIT CLICK ================= */
            $('#submitBtn').on('click', function() {

                $('#action_type').val(1);

                let validator = $('#Night_Edit').validate();

                // Validate everything
                validator.settings.ignore = [];

                addWorkerValidation();

                if ($('#Night_Edit').valid()) {
                    $('#Night_Edit')[0].submit(); // ✅ IMPORTANT
                }
            });



            /* ================= DRAFT CLICK ================= */
            $('#draftBtn').on('click', function() {

                $('#action_type').val(0); // DRAFT

                let validator = $('#Night_Edit').validate();

                // Remove previous errors
                validator.resetForm();
                $('.is-invalid').removeClass('is-invalid');

                // Ignore everything first
                validator.settings.ignore = ':input';

                // ✅ Allow ONLY Operating Management fields
                validator.settings.ignore =
                    ':input:not([name="cont_company"]):not([name="cont_location"]):not([name="cont_unit"]):not([name="cont_dept"]):not([name="project_id"]):not([name="approved_by[]"]):not([name="specific_area"])';

                // Validate only those fields
                if ($('#Night_Edit').valid()) {
                    $('#Night_Edit')[0].submit();
                }
            });


            if (CKEDITOR.instances['project_description']) {
                CKEDITOR.instances['project_description'].on('change', function() {
                    $('#project_description').valid();
                });
            }

            $(document).on('click', '.delete-equipment', function() {
                if ($('.equip_box').length <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: "{{ __('ptw.val_min_one_equipment') }}",
                        confirmButtonText: "{{ __('common.ok') }}"
                    });
                } else {
                    $(this).closest('.equip_box').remove();
                }
            });

            $(document).ready(function() {
                let isInitialLoad = true;
                var initialCompanyId = $('#cont_company').val();
                var preselectedLocationId = "{{ encryptId($ptw_night_main->ptw_loc_id) ?? '0' }}";
                var preselectedUnitId = "{{ encryptId($ptw_night_main->ptw_unit_id) ?? '0' }}";
                var preselectedDepartmentId = "{{ encryptId($ptw_night_main->ptw_dept_id) ?? '0' }}";
                if (initialCompanyId) {
                    fetchLocations(initialCompanyId, preselectedLocationId, function() {
                        fetchUnits(preselectedLocationId, preselectedUnitId, function() {
                            fetchDepartments(preselectedUnitId, preselectedDepartmentId,
                                function() {
                                    isInitialLoad = false;
                                });
                        });
                    });
                    getEmployee(preselectedDepartmentId);
                }

                $('#cont_company').on('change', function() {
                    if (!isInitialLoad) {
                        $('#approved_by').empty().append();
                    }

                    var cont_company = $(this).val();
                    $('#cont_unit').empty().append(
                        '<option value="">{{ __('ptw.select_unit') }}</option>');
                    $('#cont_dept').empty().append(
                        '<option value="">{{ __('ptw.select_department') }}</option>');

                    if (cont_company) {
                        fetchLocations(cont_company, null);
                    }
                });

                $('#cont_location').on('change', function() {
                    if (!isInitialLoad) {
                        $('#approved_by').empty().append();
                    }

                    var cont_location = $(this).val();
                    $('#cont_unit').empty().append(
                        '<option value="">{{ __('ptw.select_unit') }}</option>');
                    $('#cont_dept').empty().append(
                        '<option value="">{{ __('ptw.select_department') }}</option>');

                    if (cont_location) {
                        fetchUnits(cont_location, null);
                    }
                });

                $('#cont_unit').on('change', function() {
                    if (!isInitialLoad) {
                        $('#approved_by').empty().append();
                    }

                    var cont_unit = $(this).val();
                    $('#cont_dept').empty().append(
                        '<option value="">{{ __('ptw.select_department') }}</option>');

                    if (cont_unit) {
                        fetchDepartments(cont_unit, null);
                    }
                });

                $('#cont_dept').on('change', function() {
                    let selectedDeptIds = $(this).val();
                    getEmployee(selectedDeptIds);
                });

                function getEmployee(deptIds) {
                    $.ajax({
                        type: 'GET',
                        url: "{{ route('project_management.getmultemp') }}",
                        data: {
                            'empIds[]': deptIds,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            var selectedEmployees = @json($selectedEmployee);
                            var $employeeSelect = $('#approved_by');
                            $employeeSelect.empty();

                            $.each(response.result, function(index, employee) {
                                var isSelected = selectedEmployees.includes(employee
                                    .user_id.toString());
                                $employeeSelect.append($('<option>', {
                                    value: employee.user_id,
                                    text: employee.emp_name,
                                    selected: isSelected
                                }));
                            });

                            $employeeSelect.trigger('change');
                        },
                        error: function() {
                            console.log("Error fetching employee list");
                        }
                    });
                }

                function fetchLocations(cont_company, preselectedLocationId, callback) {
                    if (cont_company) {
                        $.ajax({
                            url: "{{ admin_url('location/ajax-list/') }}" + cont_company + '/' +
                                preselectedLocationId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                $('#cont_location').empty().append(
                                    '<option value="">{{ __('ptw.select_location') }}</option>'
                                    );
                                $.each(data, function(key, value) {
                                    var selected = (value.id == preselectedLocationId) ?
                                        'selected' : '';
                                    $('#cont_location').append('<option value="' + value
                                        .id + '" ' + selected + '>' + value.name +
                                        '</option>');
                                });
                                $('#cont_location').val(preselectedLocationId);
                                if (callback) callback();
                                $('#cont_location').append(
                                    '<option value="">{{ __('ptw.select_location') }}</option>'
                                    );
                            }
                        });
                    } else {
                        $('#cont_location').empty().append(
                            '<option value="">{{ __('ptw.select_location') }}</option>');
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
                                $('#cont_unit').empty().append(
                                    '<option value="">{{ __('ptw.select_unit') }}</option>'
                                    );
                                $.each(data, function(key, value) {
                                    var selected = (value.id == preselectedUnitId) ?
                                        'selected' : '';
                                    $('#cont_unit').append('<option value="' + value
                                        .id + '" ' + selected + '>' + value.name +
                                        '</option>');
                                });
                                if (callback) callback();
                            }
                        });
                    } else {
                        $('#cont_unit').empty().append(
                            '<option value="">{{ __('ptw.select_unit') }}</option>');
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
                                    '<option value="">{{ __('ptw.select_department') }}</option>'
                                    );
                                $.each(data, function(key, value) {
                                    var selected = (value.id ==
                                        preselectedDepartmentId) ? 'selected' : '';
                                    $('#cont_dept').append('<option value="' + value
                                        .id + '" ' + selected + '>' + value.name +
                                        '</option>');
                                });
                                if (callback) callback();
                            }
                        });
                    } else {
                        $('#cont_dept').empty().append(
                            '<option value="">{{ __('ptw.select_department') }}</option>');
                    }
                }
            });

        });

        $(document).on('click', '.add-more', function() {

            let pid = $(this).data('id');
            let container = $('#img-container-' + pid);

            let html = `
    <div class="col-md-4 image-upload">
        <div class="evidence-card">

            <div class="evidence-preview">
                <div class="empty-preview">
                    <i class="fas fa-image"></i>
                    <p>{{ __('ptw.no_image') }}</p>
                </div>
            </div>

            <div class="evidence-footer d-flex justify-content-between mt-2">
                <span class="btn btn-sm btn-outline-primary btn-file">
                    <span class="upload-text">{{ __('common.upload') }}</span>
                    <input type="file" name="images[${pid}][]" class="evidence-input" ...>
                </span>

                <button type="button" class="delete-btn">
                    <i class="fas fa-trash"></i>
                </button>
            </div>

        </div>
    </div>`;

            container.append(html);
        });


        $(document).on('click', '.addMorcerti', function(e) {
            e.preventDefault();

            let html = `
    <div class="col-md-4 col-sm-6 col-12 doc-card position-relative mt-2">

        <div class="fileinput fileinput-new mb-0">
        <span class="float-right removeCertinew"><i class="fa-solid fa-trash"></i></span>

            <div class="fileinput-preview img-thumbnail doc-preview"
                 data-trigger="fileinput">
                <img src="{{ asset('assets/images/photo.png') }}">
            </div>

            <div class="text-center mt-2">
                <span class="btn-file">
                    <span class="btn btn-sm btn-primary fileinput-new">
                        {{ __('common.upload_attachment') }}
                    </span>
                    <span class="btn btn-sm btn-warning fileinput-exists">
                        {{ __('common.change_img') }}
                    </span>

                    <input type="file"
                           name="other_doc[]"
                           class="form-control other_competency_certi"
                           accept="image/*,application/pdf">
                </span>

                <p class="mini-txt mt-1">
                    {{ __('common.doc_limit') }}
                </p>
            </div>

        </div>
    </div>
    `;

            $('.competency-details').append(html);
        });



        $(document).on('click', '.removeCertinew', function() {
            $(this).closest('.doc-card').remove();
        });


        /* DELETE IMAGE CARD */
        $(document).on('click', '.delete-btn', function() {

            let card = $(this).closest('.image-upload');
            let evidenceCard = card.find('.evidence-card');

            if (card.siblings('.image-upload').length === 0) {

                evidenceCard.find('.evidence-preview').html(`
            <div class="empty-preview">
                <i class="fas fa-image"></i>
                <p>{{ __('ptw.no_image') }}</p>
            </div>
        `);

                evidenceCard.find('.evidence-input').val('');
                evidenceCard.find('.upload-text').text("{{ __('common.upload') }}");

            } else {
                card.remove();
            }
        });



        /* ===== IMAGE PREVIEW HANDLER ===== */
        $(document).on('change', '.evidence-input', function() {

            let file = this.files[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert("{{ __('ptw.valid_image_only') }}");
                $(this).val('');
                return;
            }

            let card = $(this).closest('.evidence-card');
            let previewBox = card.find('.evidence-preview');
            let btnText = card.find('.upload-text');

            let imgURL = URL.createObjectURL(file);

            previewBox.html(`
        <img src="${imgURL}"
             class="img-fluid rounded"
             style="width:100%; height:100%; object-fit:cover;">
    `);

            // Change Upload → Change
            btnText.text("{{ __('common.change_img') }}");
        });

        /* ===== OTHER DOCUMENT IMAGE PREVIEW ===== */
        $(document).on('change', '.other_competency_certi', function() {

            let file = this.files[0];
            if (!file) return;

            // Allow only images for preview
            if (!file.type.startsWith('image/')) {
                // For PDF/DOC just show icon
                let previewBox = $(this)
                    .closest('.fileinput')
                    .find('.doc-preview');

                previewBox.html(`
                    <div class="empty-preview">
                        <i class="fas fa-file-alt"></i>
                        <p>${file.name}</p>
                    </div>
                `);
                return;
            }

            let previewBox = $(this)
                .closest('.fileinput')
                .find('.doc-preview');

            let imgURL = URL.createObjectURL(file);

            previewBox.html(`
                <img src="${imgURL}"
                    class="img-fluid"
                    style="max-width:100%; max-height:100%; object-fit:contain;">
            `);
        });


        $(document).on('click', '.recordDelete_other', function() {

            let deleteBtn = $(this);
            let id = deleteBtn.data('id');
            let card = deleteBtn.closest('.doc-card');

            // 🔒 CHECK: is this the last document?
            let totalDocs = $('.competency-details .doc-card').length;

            if (totalDocs <= 1) {
                Swal.fire({
                    icon: "warning",
                    title: "{{ __('ptw.swal_action_not_allowed') }}",
                    text: "{{ __('ptw.swal_at_least_one_document') }}",
                    confirmButtonColor: "#007bff"
                });
                return; // ⛔ stop here
            }

            Swal.fire({
                title: "{{ __('ptw.swal_are_you_sure') }}",
                text: "{{ __('ptw.swal_delete_document') }}",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "{{ __('ptw.swal_yes_delete') }}",
                cancelButtonText: "{{ __('ptw.swal_no_cancel') }}",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#dc3545"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ admin_url('ptw/night/other/delete_one') }}",
                        type: "POST",
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                        },
                        data: {
                            id: id
                        },
                        success: function(response) {
                            Swal.fire("{{ __('ptw.swal_deleted') }}", response.msg,
                            "success");
                            card.remove(); // ✅ remove only if more than one exists
                        },
                        error: function() {
                            Swal.fire("{{ __('ptw.swal_error') }}",
                                "{{ __('ptw.swal_unable_delete_document') }}", "error");
                        }
                    });
                }
            });
        });

        $(document).ready(function() {

            // ✅ Get existing row count (important for edit mode)
            let workerIndex = $('.workerDetailsRow').length;

            /* ================= ADD MORE ================= */
            $(document).on('click', '.addMoreWorker', function() {

                let html = `
        <div class="row mt-3 workerDetailsRow">

            <div class="col-md-12 d-flex justify-content-end mb-2 gap-2">
                <span class="btn btn-sm btn-success addMoreWorker">
                    <i class="fa fa-plus-square"></i> {{ __('common.add_more') }}
                </span>

                <button type="button" class="btn btn-sm btn-danger removeWorker">
                    <i class="fa fa-trash"></i>
                </button>
            </div>

            <div class="col-md-4">
                <label class="form-label require">{{ __('ptw.label_work_activity_night') }}</label>
                <textarea name="work[${workerIndex}][work_activity]"
                        class="form-control"
                        placeholder="{{ __('ptw.placeholder_work_activity') }}"></textarea>
            </div>

            <div class="col-md-2">
                <label class="form-label require">{{ __('ptw.label_skilled_workers') }}</label>
                <input type="number"
                       name="work[${workerIndex}][skilled_workers]"
                       class="form-control" min="0">
            </div>

            <div class="col-md-2">
                <label class="form-label require">{{ __('ptw.label_unskilled_workers') }}</label>
                <input type="number"
                       name="work[${workerIndex}][unskilled_workers]"
                       class="form-control" min="0">
            </div>

            <div class="col-md-4">
                <label class="form-label require">{{ __('ptw.label_foreman_contractor_name') }}</label>
                <input type="text"
                       name="work[${workerIndex}][foreman_name]"
                       class="form-control"
                       placeholder="{{ __('ptw.placeholder_name') }}">
            </div>

        </div>
        <hr>
        `;

                $('#workerWrapper').append(html);
                workerIndex++;
            });


            /* ================= REMOVE ================= */
            $(document).on('click', '.removeWorker', function() {

                if ($('.workerDetailsRow').length <= 1) {
                    alert("{{ __('ptw.at_least_one_worker') }}");
                    return;
                }

                $(this).closest('.workerDetailsRow').next('hr').remove();
                $(this).closest('.workerDetailsRow').remove();
            });

        });


        function addWorkerValidation() {

            $('.workerDetailsRow').each(function() {

                $(this).find('textarea[name*="[work_activity]"]').rules("add", {
                    required: true,
                    messages: {
                        required: "{{ __('ptw.val_work_activity_required') }}"
                    }
                });

                $(this).find('input[name*="[skilled_workers]"]').rules("add", {
                    required: true,
                    number: true,
                    messages: {
                        required: "{{ __('ptw.val_skilled_workers_required') }}",
                        number: "{{ __('ptw.val_valid_number') }}"
                    }
                });

                $(this).find('input[name*="[unskilled_workers]"]').rules("add", {
                    required: true,
                    number: true,
                    messages: {
                        required: "{{ __('ptw.val_unskilled_workers_required') }}",
                        number: "{{ __('ptw.val_valid_number') }}"
                    }
                });

                $(this).find('input[name*="[foreman_name]"]').rules("add", {
                    required: true,
                    messages: {
                        required: "{{ __('ptw.val_foreman_required') }}"
                    }
                });

            });
        }
    </script>
@endpush
