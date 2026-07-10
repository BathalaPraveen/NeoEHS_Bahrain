@extends('admin.layouts.layout')
@section('title', __('hira.hira_edit_form'))
@section('pageurl', admin_url('hira/list'))
@section('content')


    @push('style')
        <style>
            .require::after {
                content: ' *';
                color: red;
            }
            html, body {
            max-width: 100%;
            overflow-x: hidden!important;
            }

            .risk-table-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }


            .table-nowrap th,
            .table-nowrap td {
                white-space: nowrap;
            }


            #risk_table {
                min-width: 1400px;
                /* adjust if needed */
            }

            #risk_table input,
            #risk_table select {
                min-width: 150px;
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('hira.hira_breadcrumb') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('hira.hira_form') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('hira.hira_edit_form') }}</li>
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
                                        <label for=""
                                        class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                        id="card-header-box">{{ __('hira.hira_edit_form') }}</label>

                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('hira/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="hiraedit" novalidate method="POST" action="{{ admin_url('hira/edit/submit') }}"
                                    autocomplete="off" enctype="multipart/form-data" novalidate>

                                    <div class="p-4 border rounded">
                                        @csrf
                                        <div class="row g-3">

                                        <label for=""
                                            class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                            id="card-header-box">{{ __('hira.hse_observer_details') }}</label>

                                            <input type="hidden" name="id" id="id"
                                                value="{{ encryptId($hiraData->main_auto_id) }}">

                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_hse_observer') }}</label>
                                                <input type="text" readonly name="reporter" id='reporter'
                                                    class="form-control" value="{{ getUsername($hiraData->reporter_id) }}">
                                            </div>


                                            <div class="col-md-4 form-input" style="display:none;">
                                                <label class="form-label">{{ __('hira.label_reporter_id') }}</label>
                                                <input type="text" readonly name="reporter_id" id='reporter_id'
                                                    class="form-control" value="{{ $hiraData->reporter_id }}">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('common.des_name') }}</label>
                                                <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                    class="form-control"
                                                    value="{{ getUserdesignation($hiraData->reporter_designation_id) }}">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('common.created_date_time') }}</label>
                                                <input type="text" readonly name="report_datetime" id='report_datetime'
                                                    class="form-control"
                                                    value="{{ Displaydatetimeformat($hiraData->reported_datetime) }}">
                                            </div>

                                        </div>

                                        <div class="row g-3" style="padding-top: 50px;">

                                            <label for=""
                                            class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                            id="card-header-box">{{ __('common.operating_management_details') }}</label>

                                            <div class="col-md-4 form-input">
                                                <label class="form-label require">{{ __('common.company_name') }}</label>
                                                <select name="cont_company" id="cont_company" class=" form-control select2"
                                                    disabled style="width: 100%">
                                                    <option value="">{{ __('common.select_comp') }}</option>
                                                    @foreach ($companyList as $list)
                                                        <option value="{{ encryptId($list->id) }}"
                                                            @if ($hiraData->fk_company_id == $list->id) selected @endif>
                                                            {{ $list->company_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger cont_company_error"
                                                    style="font-size: 12px;"></span>
                                                    <input type="hidden" id="cont_company" name="cont_company" value="{{ $hiraData->main_auto_id }}">
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label class="form-label require">{{ __('common.loc_name') }}</label>
                                                <select name="cont_location" id="cont_location"
                                                    class=" form-control select2" disabled style="width: 100%">
                                                    <option value="">{{ __('common.select_loc') }}</option>
                                                </select>
                                                <span class="text-danger cont_location_error"
                                                    style="font-size: 12px;"></span>
                                                <input type="hidden" id="cont_location" name="cont_location" value="{{ $hiraData->fk_company_id }}">
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label class="form-label require">{{ __('common.unit_name') }}</label>
                                                <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                    disabled style="width: 100%">
                                                    <option value="">{{ __('common.select_unit') }}</option>
                                                </select>
                                                <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                                <input type="hidden" id="cont_unit" name="cont_unit" value="{{ $hiraData->fk_unit_id }}">
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label class="form-label require">{{ __('common.dept_name') }}</label>
                                                <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_dept') }}</option>
                                                </select>
                                                <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label class="form-label require">{{ __('common.project_name') }}</label>
                                                <select name="fk_project_id" id="fk_project_id" disabled
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">{{ __('common.select_proj') }}</option>
                                                    @foreach ($ProjectList as $list)
                                                        <option value="{{ encryptId($list->id) }}"
                                                            @if ($hiraData->fk_project_id == $list->id) selected @endif>
                                                            {{ $list->project_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>



                                        </div>
                                        <div class="row g-3 pt-4">

                                         
                                            <label for=""
                                                class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                id="card-header-box">{{ __('hira.hira_breadcrumb') }}</label>

                                            <!-- Doc No -->
                                            <div class="col-md-4 form-input">
                                                <label class="form-label require">{{ __('hira.label_doc_no') }}</label>
                                                <input type="text" name="doc_no" id="doc_no" class="form-control"
                                                    value="{{ $hiraData->hira_no }}">
                                                <span class="text-danger small"></span>
                                            </div>

                                            <!-- Review By -->
                                               <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('hira.label_review_by') }}</label>
                                            <select name="review_by" id="review_by" class="form-control select2" style="width:100%">
                                                <option value="">{{ __('common.select_emp') }}</option>
                                            </select>
                                            <span class="text-danger review_by_error small"></span>
                                        </div>


                                            <!-- Empty column for alignment -->
                                            <div class="col-md-4"></div>

                                            <!-- Activity Details (Full Width) -->
                                            <div class="col-md-12 form-input">
                                                <label class="form-label require">{{ __('hira.label_activity_details') }}</label>
                                                <textarea name="activity_details" id="activity_details" class="form-control" rows="3">{{ $hiraData->activity_details }}</textarea>
                                                <span class="text-danger small"></span>
                                            </div>

                                            <!-- Issue No -->
                                            <div class="col-md-3 form-input">
                                                <label class="form-label require">{{ __('hira.label_issue_no') }}</label>
                                                <input type="text" name="issue_no" id="issue_no"
                                                    class="form-control" value="{{ $hiraData->hira_no }}">
                                                <span class="text-danger small"></span>
                                            </div>

                                            <!-- Issue Date -->
                                            <div class="col-md-3 form-input">
                                                <label class="form-label require">{{ __('hira.label_issue_date') }}</label>
                                                <input type="text" name="issue_date" id="issue_date"
                                                    class="form-control"
                                                    value="{{ $hiraData->hira_issue_date ? Displaydateformat($hiraData->hira_issue_date) : '' }}">
                                                <span class="text-danger small"></span>
                                            </div>

                                            <!-- Revision No -->
                                            <div class="col-md-3 form-input">
                                                <label class="form-label require">{{ __('hira.label_revision_no') }}</label>
                                                <input type="text" name="revision_no" id="revision_no"
                                                    class="form-control" value="{{ $hiraData->hira_revision_no }}">
                                                <span class="text-danger small"></span>
                                            </div>

                                            <!-- Revision Date -->
                                            <div class="col-md-3 form-input">
                                                <label class="form-label require">{{ __('hira.label_revision_date') }}</label>
                                                <input type="text" name="revision_date" id="revision_date"
                                                    class="form-control"
                                                    value="{{ $hiraData->hira_revision_date ? Displaydateformat($hiraData->hira_revision_date) : '' }}">
                                                <span class="text-danger small"></span>
                                            </div>

                                        </div>


                                        <div class="table-responsive risk-table-wrapper mt-5">
                                            <table class="table table-bordered table-nowrap" id="risk_table">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>{{ __('hira.label_hira_id') }}</th>
                                                        <th>{{ __('common.dept_name') }}</th>
                                                        <th>{{ __('hira.label_activity_details') }}</th>
                                                        <th>{{ __('hira.label_hazard') }}</th>
                                                        <th>{{ __('hira.abbr_severity') }}</th>
                                                        <th>{{ __('hira.abbr_likelihood') }}</th>
                                                        <th>{{ __('hira.abbr_risk_rate') }}</th>
                                                        <th>{{ __('hira.label_risk_level') }}</th>
                                                        <th>{{ __('hira.label_latest_action') }}</th>
                                                        <th>{{ __('hira.label_required_action') }}</th>
                                                        <th>{{ __('common.status') }}</th>
                                                        <th>{{ __('hira.label_recommendation_atar') }}</th>
                                                        <th>{{ __('common.action') }}</th>
                                                    </tr>
                                                </thead>

                                                <tbody id="risk_body">
                                                    @forelse($risks as $i => $risk)
                                                        <tr id="row_{{ $i }}">

                                                            <input type="hidden"
                                                                name="risk[{{ $i }}][risk_id]"
                                                                value="{{ $risk->rp_auto_id }}">

                                                            <td>
                                                                <input type="text"
                                                                    name="risk[{{ $i }}][hira_no]"
                                                                    class="form-control"
                                                                    value="{{ $risk->hira_sub_num }}">
                                                            </td>

                                                            <td >
                                                                <input type="hidden"
                                                                    name="risk[{{ $i }}][department_old]"
                                                                    id="dept_old_{{ $i }}"
                                                                    value="{{ encryptId($risk->fk_dept_id) }}">

                                                                <select name="risk[{{ $i }}][department]"
                                                                    id="dept_{{ $i }}"
                                                                    class="form-control select2 specificDepartment_Risk"style="width:100%">

                                                                </select>
                                                            </td>


                                                            <td>
                                                                <input type="text"
                                                                    name="risk[{{ $i }}][activity]"
                                                                    class="form-control"
                                                                    value="{{ $risk->aps_details }}">
                                                            </td>
                                                            <td>
                                                                <div id="hazard_block_{{ $i }}">
                                                                    @forelse ($risk->hazards as $hz)
                                                                        <div class="d-flex mb-1 hazard-row"
                                                                            data-id="{{ $hz->haz_id }}">
                                                                            <input type="text"
                                                                                name="risk[{{ $i }}][hazard_name][]"
                                                                                class="form-control me-1"
                                                                                value="{{ $hz->hazard_name }}">
                                                                            <input type="hidden"
                                                                                name="risk[{{ $i }}][haz_hidden_id][]"
                                                                                value="{{ $hz->haz_id }}">
                                                                            <button type="button"
                                                                                class="btn btn-danger btn-sm remove-existing-hazard">-</button>
                                                                        </div>
                                                                      @empty
                                                                        {{-- ✅ default empty box --}}
                                                                        <div class="d-flex mb-1 hazard-row">
                                                                            <input type="text"
                                                                                name="risk[{{ $i }}][hazard_name][]"
                                                                                class="form-control me-1"
                                                                                value="">
                                                                            <input type="hidden"
                                                                                name="risk[{{ $i }}][haz_hidden_id][]"
                                                                                value="">
                                                                        </div>
                                                                    @endforelse
                                                                   <button type="button" class="btn btn-success btn-sm"  onclick="add_hazard({{ $i }})">+</button>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <select name="risk[{{ $i }}][severity]"
                                                                    id="seve_{{ $i }}" class="form-control"
                                                                    onchange="getriskmatrix({{ $i }})">
                                                                    @foreach ($severity as $k => $v)
                                                                        <option value="{{ $k }}"
                                                                            {{ $risk->severity == $k ? 'selected' : '' }}>
                                                                            {{ $v }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>

                                                            <td>
                                                                <select name="risk[{{ $i }}][likelihood]"
                                                                    id="likel_{{ $i }}" class="form-control"
                                                                    onchange="getriskmatrix({{ $i }})">
                                                                    @foreach ($likelihood as $k => $v)
                                                                        <option value="{{ $k }}"
                                                                            {{ $risk->likelihood == $k ? 'selected' : '' }}>
                                                                            {{ $v }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="hidden"
                                                                    name="risk[{{ $i }}][risk_rate]"
                                                                    id="risk_val_{{ $i }}"
                                                                    value="{{ $risk->fk_risk_rate }}">
                                                                <div id="risk_val_show_{{ $i }}">
                                                                    {{ $risk->fk_risk_rate }}</div>
                                                            </td>

                                                            <td>
                                                                <input type="hidden"
                                                                    name="risk[{{ $i }}][color_code]"
                                                                    id="color_{{ $i }}"
                                                                    value="{{ $risk->fk_risk_level_col_code }}">
                                                                <div id="risk_clr_{{ $i }}"
                                                                    style="height:20px;background:{{ $risk->fk_risk_level_col_code }}">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div id="latest_action_block_{{ $i }}">
                                                                    @forelse ($risk->latestActions as $la)
                                                                        <div class="d-flex mb-1 latest-action-row"
                                                                            data-id="{{ $la->cause_auto_id }}">
                                                                            <input type="text"
                                                                                name="risk[{{ $i }}][latest_action][]"
                                                                                value="{{ $la->cause_name }}">
                                                                            <input type="hidden"
                                                                                name="risk[{{ $i }}][latest_action_id][]"
                                                                                value="{{ $la->cause_auto_id }}">
                                                                            <button type="button"
                                                                                class="btn btn-danger btn-sm remove-existing-latest-action">-</button>
                                                                        </div>
                                                                      @empty
                                                                        <div class="d-flex mb-1">
                                                                            <input type="text"
                                                                                name="risk[{{ $i }}][latest_action][]"
                                                                                class="form-control me-1"
                                                                                value="">
                                                                            <input type="hidden"
                                                                                name="risk[{{ $i }}][latest_action_id][]"
                                                                                value="">
                                                                        </div>
                                                                    @endforelse
                                                                    <button type="button" class="btn btn-success btn-sm"
                                                                        onclick="add_latest_action({{ $i }})">+</button>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div id="required_action_block_{{ $i }}">
                                                                    @forelse ($risk->requiredActions as $ra)
                                                                        <div class="d-flex mb-1 required-row"
                                                                            data-id="{{ $ra->control_auto_id }}">
                                                                            <input type="text"
                                                                                name="risk[{{ $i }}][required_action][]"
                                                                                value="{{ $ra->control_name }}">
                                                                            <input type="hidden"
                                                                                name="risk[{{ $i }}][required_action_id][]"
                                                                                value="{{ $ra->control_auto_id }}">
                                                                            <button type="button"
                                                                                class="btn btn-danger btn-sm remove-existing-required-action">-</button>
                                                                        </div>
                                                                         @empty
                                                                       <div class="d-flex mb-1 required-row">
                                                                            <input type="text"
                                                                                name="risk[{{ $i }}][required_action][]"
                                                                                class="form-control me-1"
                                                                                value="">
                                                                            <input type="hidden"
                                                                                name="risk[{{ $i }}][required_action_id][]"
                                                                                value="">
                                                                        </div>
                                                                    @endforelse
                                                                    <button type="button" class="btn btn-success btn-sm"
                                                                        onclick="add_required_action({{ $i }})">+</button>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <select name="risk[{{ $i }}][hazard_status]"
                                                                    class="form-control">
                                                                    @foreach ($statusDatas as $k => $v)
                                                                        <option value="{{ $k }}"
                                                                            {{ $risk->fk_haz_type_id == $k ? 'selected' : '' }}>
                                                                            {{ $v }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </td>

                                                            <td>
                                                                <select name="risk[{{ $i }}][recommendation]"
                                                                    class="form-control recommendation"
                                                                    data-index="{{ $i }}">
                                                                    @foreach ($RecoCntrlDatas as $k => $v)
                                                                        <option value="{{ $k }}"
                                                                            {{ $risk->recommened_control == $k ? 'selected' : '' }}>
                                                                            {{ $v }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>

                                                                <input type="text"
                                                                    name="risk[{{ $i }}][rec_yes_text]"
                                                                    id="rec_yes_{{ $i }}"
                                                                    class="form-control mt-1 rec-yes-text"
                                                                    value="{{ $risk->recommened_control_text }}"
                                                                    style="{{ $risk->recommened_control == 2 ? '' : 'display:none' }}">
                                                            </td>

                                                              <td>
                                                                <select name="risk[{{ $i }}][status]"
                                                                    class="form-control">
                                                                    @foreach ($atarStatus as $k => $v)
                                                                        <option value="{{ $k }}"
                                                                            {{ $risk->risk_pro_end_status == $k ? 'selected' : '' }}>
                                                                            {{ $v }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <button type="button"
                                                                    class="btn btn-danger btn-sm remove-risk-row"
                                                                    data-risk-id="{{ $risk->rp_auto_id }}"
                                                                    data-row="#row_{{ $i }}">
                                                                    X
                                                                </button>
                                                            </td>


                                                        </tr>
                                                    @empty
                                                     <tr id="row_0">
                                                        <td>
                                                            <input type="text" name="risk[0][hira_no]" class="form-control">
                                                        </td>

                                                        <td style="width:170px">
                                                            <input type="hidden" name="risk[0][department_old]" id="dept_old_0" value="">
                                                            <select name="risk[0][department]" id="dept_0" class="form-control select2 specificDepartment_Risk">
                                                                <option value="">{{ __('common.select_dept') }}</option>
                                                            </select>
                                                        </td>

                                                        <td style="width:300px">
                                                            <input type="text" name="risk[0][activity]" class="form-control">
                                                        </td>

                                                        <td style="width:300px">
                                                            <div id="hazard_block_0">
                                                                <div class="d-flex">
                                                                    <input type="text" name="risk[0][hazard][]" class="form-control me-1">
                                                                    <button type="button" class="btn btn-success btn-sm" onclick="add_hazard(0)">+</button>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td style="width:90px">
                                                            <select name="risk[0][severity]" id="seve_0" class="form-control" onchange="getriskmatrix(0)">
                                                                @foreach ($severity as $k => $v)
                                                                    <option value="{{ $k }}">{{ $v }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>

                                                        <td style="width:90px">
                                                            <select name="risk[0][likelihood]" id="likel_0" class="form-control" onchange="getriskmatrix(0)">
                                                                @foreach ($likelihood as $k => $v)
                                                                    <option value="{{ $k }}">{{ $v }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>

                                                        <td style="width:60px">
                                                            <input type="hidden" name="risk[0][risk_rate]" id="risk_val_0">
                                                            <div id="risk_val_show_0"></div>
                                                        </td>

                                                        <td style="width:60px">
                                                            <input type="hidden" name="risk[0][color_code]" id="color_0">
                                                            <div id="risk_clr_0" style="height:20px;"></div>
                                                        </td>

                                                        <td style="width:300px">
                                                            <div id="latest_action_block_0">
                                                                <div class="d-flex mb-1">
                                                                    <input type="text" name="risk[0][latest_action][]" class="form-control me-1">
                                                                    <button type="button" class="btn btn-success btn-sm" onclick="add_latest_action(0)">+</button>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td style="width:300px">
                                                            <div id="required_action_block_0">
                                                                <div class="d-flex mb-1">
                                                                    <input type="text" name="risk[0][required_action][]" class="form-control me-1">
                                                                    <button type="button" class="btn btn-success btn-sm" onclick="add_required_action(0)">+</button>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td style="width:100px">
                                                            <select name="risk[0][hazard_status]" class="form-control select2">
                                                                @foreach ($statusDatas as $k => $v)
                                                                    <option value="{{ $k }}">{{ $v }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>

                                                        <td style="width:220px">
                                                            <select name="risk[0][recommendation]" class="form-control select2 recommendation" data-index="0">
                                                                @foreach ($RecoCntrlDatas as $k => $vr)
                                                                    <option value="{{ $k }}">{{ $vr }}</option>
                                                                @endforeach
                                                            </select>
                                                            <input type="text" name="risk[0][rec_yes_text]" class="form-control mt-1 rec-yes-text" id="rec_yes_0" placeholder="{{ __('hira.placeholder_recommendation') }}" style="display:none;">
                                                        </td>

                                                       <td style="width:100px">
                                                            <select name="risk[0][status]" class="form-control select2">
                                                                @foreach ($atarStatus as $k => $v)
                                                                    <option value="{{ $k }}">{{ $v }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>

                                                        <td>
                                                            {{-- <button type="button" class="btn btn-danger btn-sm" onclick="remove_row(0)">X</button> --}}
                                                        </td>
                                                    </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="text-end mt-3">
                                            <button type="button" class="btn btn-secondary" onclick="add_more()">
                                                {{ __('hira.btn_add_row') }}
                                            </button>
                                        </div>


                                    </div>

                            </div>
                            <div class="row card-bottom d-flex">
                                <div class="submit-button col-12 mt-2 mb-3 text-center">
                                    <hr>
                                    <input type="hidden" name="action_type" id="action_type" value="1">
                                    <x-button-submit></x-button-submit>
                                    <button type="button" id="drafted" attr_drft="0"
                                        class="btn btn-info submit-buttons">{{ __('common.draft') }}</button>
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

        $(document).ready(function() {
            $("#issue_date, #revision_date").datepicker({
                dateFormat: "yy-mm-dd",
                changeMonth: true,
                changeYear: true,
                maxDate: 0 // optional → disable future dates
            });
        });
        $(document).ready(function() {
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "{{ encryptId($hiraData->fk_location_id) ?? '0' }}";
            var preselectedUnitId = "{{ encryptId($hiraData->fk_unit_id) ?? '0' }}";
            var preselectedDepartmentId = "{{ encryptId($hiraData->fk_department_id) ?? '0' }}";
            var preselectedreview_by = "{{ $hiraData->review_by ?? '0' }}";
            if (initialCompanyId) {
                fetchLocations(initialCompanyId, preselectedLocationId, function() {
                    var cont_location = preselectedLocationId;
                    fetchUnits(cont_location, preselectedUnitId, function() {
                        var cont_unit = preselectedUnitId;
                        fetchDepartments(cont_unit, preselectedDepartmentId);
                    });
                });
                 fetchReviewer(initialCompanyId, preselectedreview_by);   // <<< ADD THIS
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
                            console.log("Fetched Locations:", data);
                            console.log("Preselected Location ID:", preselectedLocationId);

                            $('#cont_location').empty().append(
                                '<option value="">{{ __('common.select_loc') }}</option>');
                            $.each(data, function(key, value) {
                                console.log("Comparing:", value.id, "with",
                                    preselectedLocationId);
                                var selected = (String(value.id).trim() === String(
                                    preselectedLocationId).trim()) ? 'selected' : '';
                                console.log("Result:", selected);
                                $('#cont_location').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            $('#cont_location').val(preselectedLocationId).trigger('change');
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

          function fetchReviewer(initialCompanyId, preselectedreview_by, callback) {
                if (initialCompanyId) {
                    $.ajax({
                        url: "{{ admin_url('employee/getReviewer/') }}" + initialCompanyId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#review_by').empty().append(
                                '<option value="">{{ __('hira.select_reviewer') }}</option>');
                            $.each(data, function(key, value) {

                                var selected = (value.user_id == preselectedreview_by) ?
                                    'selected' : '';
                                $('#review_by').append('<option value="' + value.user_id + '" ' +
                                    selected + '>' + value.emp_name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#review_by').empty().append('<option value="">{{ __('hira.select_reviewer') }}</option>');
                }
            }
        });



    function textRule(msg, max = 25) {
        return {
            required: true,
            minlength: 3,
            maxlength: max,
            normalizer: function(value) {
                return $.trim(value);
            },
            messages: {
                required: msg,
                minlength: "{{ __('common.minchar') }}",
                maxlength: "{{ __('common.maxchar') }}"
            }
        };
    }

        $.validator.setDefaults({
            ignore: []
        });
        $(document).ready(function() {
            function validateFieldGroup(selector, errorMessage) {
                let isValid = true;
                $(selector).each(function() {
                    let field = $(this);
                    let errorSpan = field.closest('.form-group').find('.useeafterfix_error');
                    errorSpan.text('');
                    field.removeClass('invalid-input');

                    if (!field.val()) {
                        errorSpan.text(errorMessage);
                        field.addClass('invalid-input');
                        isValid = false;
                    }
                });
                return isValid;
            }
            const encType3 = "{{ encryptId(3) }}";

            // function addRiskRowRules(i) {
            //     const req = (msg) => ({
            //         required: true,
            //         messages: {
            //             required: msg
            //         }
            //     });

            //     $(`[name="risk[${i}][hira_no]"]`).rules("add", req("HIRA No required"));



            //     $(`[name="risk[${i}][department]"]`).rules("add", req("{{ __('common.select_dept') }}"));
            //     $(`[name="risk[${i}][activity]"]`).rules("add", req("Activity required"));

            //     // first hazard input required (your first row uses hazard[] but add_hazard uses hazard_name[])
            //     let hz1 = $(`[name="risk[${i}][hazard][]"]`).first();
            //     let hz2 = $(`[name="risk[${i}][hazard_name][]"]`).first();
            //     if (hz1.length) hz1.rules("add", req("Hazard required"));
            //     if (hz2.length) hz2.rules("add", req("Hazard required"));

            //     $(`[name="risk[${i}][severity]"]`).rules("add", req("{{ __('hira.val_select_severity') }}"));
            //     $(`[name="risk[${i}][likelihood]"]`).rules("add", req("{{ __('hira.val_select_likelihood') }}"));
            //     $(`[name="risk[${i}][status]"]`).rules("add", req("{{ __('common.select_status') }}"));
            //     $(`[name="risk[${i}][recommendation]"]`).rules("add", req("{{ __('hira.val_select_recommendation') }}"));

            //     // latest/required action - first input required
            //     $(`[name="risk[${i}][latest_action][]"]`).first().rules("add", req("Latest Action required"));
            //     $(`[name="risk[${i}][required_action][]"]`).first().rules("add", req("Required Action required"));
            // }
            function addRiskRowRules(i) {

                const req = (msg) => ({
                    required: true,
                    messages: { required: msg }
                });


                $(`[name="risk[${i}][hira_no]"]`).rules("add", textRule("{{ __('hira.val_hira_no_required') }}", 25));

                $(`[name="risk[${i}][activity]"]`).rules("add", textRule("{{ __('hira.val_activity_required') }}"));

                let hz1 = $(`[name="risk[${i}][hazard][]"]`).first();
                let hz2 = $(`[name="risk[${i}][hazard_name][]"]`).first();

                if (hz1.length) hz1.rules("add", textRule("{{ __('hira.val_hazard_required') }}"));
                if (hz2.length) hz2.rules("add", textRule("{{ __('hira.val_hazard_required') }}"));

                $(`[name="risk[${i}][department]"]`).rules("add", req("{{ __('common.select_dept') }}"));
                $(`[name="risk[${i}][severity]"]`).rules("add", req("{{ __('hira.val_select_severity') }}"));
                $(`[name="risk[${i}][likelihood]"]`).rules("add", req("{{ __('hira.val_select_likelihood') }}"));
                $(`[name="risk[${i}][status]"]`).rules("add", req("{{ __('common.select_status') }}"));
                $(`[name="risk[${i}][recommendation]"]`).rules("add", req("{{ __('hira.val_select_recommendation') }}"));
                $(`[name="risk[${i}][rec_yes_text]"]`).rules("add", {
                    required: function () {
                        return $(`[name="risk[${i}][recommendation]"]`).val() == '2';
                    },
                    minlength: 3,
                    maxlength: 255,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    messages: {
                        required: "{{ __('hira.val_recommendation_required') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('hira.val_max_255_chars') }}"
                    }
                });
                $(`[name="risk[${i}][latest_action][]"]`).first().rules("add", textRule("{{ __('hira.val_latest_action_required') }}"));
                $(`[name="risk[${i}][required_action][]"]`).first().rules("add", textRule("{{ __('hira.val_required_action_required') }}"));
            }
            function addRiskRulesForAllRows() {
                $('#risk_body tr[id^="row_"]').each(function() {
                    const id = $(this).attr('id'); // row_0
                    const i = parseInt(id.split('_')[1], 10);
                    addRiskRowRules(i);
                });
            }


            function initializeValidation(isDraft) {

                if ($('#hiraedit').data('validator')) {
                    $('#hiraedit').validate().destroy();
                }

                const rules = {
                    cont_company: {
                        required: true
                    },
                    cont_location: {
                        required: true
                    },
                    cont_unit: {
                        required: true
                    },
                    cont_dept: {
                        required: true
                    },
                    fk_project_id: {
                        required: true
                    },
                };

                const messages = {
                    cont_company: {
                        required: "{{ __('hira.val_select_company') }}"
                    },
                    cont_location: {
                        required: "{{ __('common.select_loc') }}"
                    },
                    cont_unit: {
                        required: "{{ __('common.select_unit') }}"
                    },
                    cont_dept: {
                        required: "{{ __('common.select_dept') }}"
                    },
                    fk_project_id: {
                        required: "{{ __('common.select_proj') }}"
                    },
                };

                if (!isDraft) {
                    Object.assign(rules, {
                        doc_no: {
                            required: true,
                            minlength:3,
                            maxlength:25,
                            normalizer: function(value) {
                                return $.trim(value);
                            }
                        },
                        review_by: {
                            required: true
                        },
                        activity_details: {
                            required: true,
                            minlength:3,
                            maxlength:255,
                            normalizer: function(value) {
                                return $.trim(value);
                            }
                        },
                        issue_no: {
                            required: true,
                             minlength:1,
                            maxlength:25,
                            normalizer: function(value) {
                                return $.trim(value);
                            }
                        },
                        issue_date: {
                            required: true
                        },
                        revision_no: {
                            required: true,
                             minlength:1,
                            maxlength:25,
                            normalizer: function(value) {
                                return $.trim(value);
                            }
                        },
                        revision_date: {
                            required: true
                        }
                    });

                    Object.assign(messages, {
                        doc_no: {
                            required: "{{ __('hira.val_doc_no_required') }}",
                            minlength: "{{ __('common.minchar') }}",
                            maxlength: "{{ __('hira.val_max_25_chars') }}"
                        },
                        review_by: {
                            required: "{{ __('hira.val_review_by_required') }}"
                        },
                        activity_details: {
                            required: "{{ __('hira.val_activity_details_required') }}",
                            minlength: "{{ __('common.minchar') }}",
                            maxlength: "{{ __('hira.val_max_255_chars') }}"
                        },
                        issue_no: {
                            required: "{{ __('hira.val_issue_no_required') }}",
                            minlength: "{{ __('hira.val_min_1_chars') }}",
                            maxlength: "{{ __('hira.val_max_25_chars') }}"
                        },
                        issue_date: {
                            required: "{{ __('hira.val_issue_date_required') }}"
                        },
                        revision_no: {
                            required: "{{ __('hira.val_revision_no_required') }}",
                            minlength: "{{ __('hira.val_min_1_chars') }}",
                            maxlength: "{{ __('hira.val_max_25_chars') }}"
                        },
                        revision_date: {
                            required: "{{ __('hira.val_revision_date_required') }}"
                        }
                    });
                }
                $('#hiraedit').validate({
                    ignore: ":hidden:not(.select2-hidden-accessible)",
                    rules: rules,
                    messages: messages,
                    errorElement: 'span',

                    errorPlacement: function(error, element) {

    error.addClass('invalid-feedback d-block');

    // Select2 fix
    if (element.hasClass('select2-hidden-accessible')) {
        element.next('.select2-container').after(error);
        return;
    }

    // 🔥 FLEX FIELD FIX (hazard / latest / required)
    if (element.closest('.d-flex').length) {
        element.closest('.d-flex').after(error);
        return;
    }

    // Table inputs
    if (element.closest('#risk_table').length) {
        element.after(error);
        return;
    }

    // Default
    let holder = element.closest('.form-input');
    if (holder.length) {
        holder.append(error);
    } else {
        element.after(error);
    }
},

                    highlight: function(element) {
                        $(element).addClass('is-invalid');
                        if ($(element).hasClass('select2-hidden-accessible')) {
                            $(element).next('.select2-container')
                                .find('.select2-selection')
                                .addClass('is-invalid');
                        }
                    },

                    unhighlight: function(element) {
                        $(element).removeClass('is-invalid');
                        if ($(element).hasClass('select2-hidden-accessible')) {
                            $(element).next('.select2-container')
                                .find('.select2-selection')
                                .removeClass('is-invalid');
                        }
                    },

                    submitHandler: function(form) {
                        form.submit();
                    },
                });

                // add risk rules for existing rows (edit page already has rows)
                if (!isDraft) {
                    addRiskRulesForAllRows();
                }
            }

 $(document).on("click", "#drafted", function(e) {

    e.preventDefault();

    initializeValidation(true);

    if (!$("#hiraedit").valid()) {
        return false;
    }

    $("#action_type").val(0);

    // 🔥 CALL GLOBAL SWAL
    showSwal(this, $("#hiraedit")[0]);
});

$(document).on('click', '.submit-buttons', function(e) {

    if ($(this).attr('id') === 'drafted') return;

    e.preventDefault(); // 🔥 STOP DEFAULT

    initializeValidation(false);

    if (!$('#hiraedit').valid()) {
        return false;
    }

    $('#action_type').val(1);

    // 🔥 CALL GLOBAL SWAL
    showSwal(this, $('#hiraedit')[0]);
});


        });


        let deptOptionsHtml = '<option value="">{{ __('common.select_dept') }}</option>';

        function loadDepartmentsByUnit(unitId) {

            if (!unitId) {
                deptOptionsHtml = '<option value="">{{ __('common.select_dept') }}</option>';
                $('.specificDepartment_Risk').html(deptOptionsHtml).trigger('change.select2');
                return;
            }

            $.ajax({
                url: "{{ admin_url('department/ajax-list') }}/" + unitId + "/0",
                type: "GET",
                dataType: "json",
                success: function(data) {

                    deptOptionsHtml = '<option value="">{{ __('common.select_dept') }}</option>';
                    $.each(data, function(i, v) {
                        deptOptionsHtml += `<option value="${v.id}">${v.name}</option>`;
                    });

                    // update all current department dropdowns
                    $('.specificDepartment_Risk').each(function() {
                        let $sel = $(this);
                        let idx = $sel.attr('id').split('_')[1];
                        let old = $('#dept_old_' + idx).val(); // only if you have hidden old

                        $sel.html(deptOptionsHtml);

                        if (old) $sel.val(old);

                          $sel.select2({ width: '100%' });

                          $sel.trigger('change');
                    });
                }
            });
        }

        $(document).on('change', '#cont_unit', function() {
            loadDepartmentsByUnit($(this).val());
        });

        // on edit page load
        $(document).ready(function() {
            loadDepartmentsByUnit($('#cont_unit').val());
        });


        let rowCount = {{ max(count($risks), 1) }};

        function add_more() {

            // let i = rowCount;
                let i = $('#risk_body tr').length;


            let row = `
      <tr id="row_${i}">
        <td>
            <input type="text" name="risk[${i}][hira_no]" class="form-control">
        </td>
        <td>
            <select name="risk[${i}][department]"
                    id="dept_${i}"
                    class="form-control select2 specificDepartment_Risk">
                <option value="">{{ __('common.select_dept') }}</option>
            </select>
        </td>
        <td>
            <input type="text" name="risk[${i}][activity]" class="form-control">
        </td>
        <td>
            <div id="hazard_block_${i}">
                <div class="d-flex mb-1">
                    <input type="text"
                           name="risk[${i}][hazard_name][]"
                           class="form-control me-1">
                    <button type="button"
                            class="btn btn-success btn-sm"
                            onclick="add_hazard(${i})">+</button>
                </div>
            </div>
        </td>
        <td>
            <select name="risk[${i}][severity]"
                    id="seve_${i}"
                    class="form-control"
                    onchange="getriskmatrix(${i})">
                @foreach ($severity as $k => $v)
                    <option value="{{ $k }}">{{ $v }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <select name="risk[${i}][likelihood]"
                    id="likel_${i}"
                    class="form-control"
                    onchange="getriskmatrix(${i})">
                @foreach ($likelihood as $k => $v)
                    <option value="{{ $k }}">{{ $v }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <input type="hidden" name="risk[${i}][risk_rate]" id="risk_val_${i}">
            <div id="risk_val_show_${i}"></div>
        </td>
        <td>
            <input type="hidden" name="risk[${i}][color_code]" id="color_${i}">
            <div id="risk_clr_${i}" style="height:20px;"></div>
        </td>
        <td>
            <div id="latest_action_block_${i}">
                <div class="d-flex mb-1">
                    <input type="text"
                           name="risk[${i}][latest_action][]"
                           class="form-control me-1">
                    <button type="button"
                            class="btn btn-success btn-sm"
                            onclick="add_latest_action(${i})">+</button>
                </div>
            </div>
        </td>
        <td>
            <div id="required_action_block_${i}">
                <div class="d-flex mb-1">
                    <input type="text"
                           name="risk[${i}][required_action][]"
                           class="form-control me-1">
                    <button type="button"
                            class="btn btn-success btn-sm"
                            onclick="add_required_action(${i})">+</button>
                </div>
            </div>
        </td>
        <td>
            <select name="risk[${i}][hazard_status]" class="form-control">
                @foreach ($statusDatas as $k => $v)
                    <option value="{{ $k }}">{{ $v }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <select name="risk[${i}][recommendation]"
                    class="form-control recommendation"
                    data-index="${i}">
                @foreach ($RecoCntrlDatas as $k => $v)
                    <option value="{{ $k }}">{{ $v }}</option>
                @endforeach
            </select>
            <input type="text"
                   name="risk[${i}][rec_yes_text]"
                   id="rec_yes_${i}"
                   class="form-control mt-1 rec-yes-text"
                   style="display:none;"
                   placeholder="{{ __('hira.placeholder_recommendation') }}">
        </td>
          <td>
            <select name="risk[${i}][status]" class="form-control select2">
                @foreach ($atarStatus as $k => $v)
                    <option value="{{ $k }}">{{ $v }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <button type="button"
                    class="btn btn-danger btn-sm"
                    onclick="remove_row(${i})">X</button>
        </td>
    </tr>
    `;

            $('#risk_body').append(row);
            $('#dept_' + i).html(deptOptionsHtml).trigger('change.select2');
            $('#dept_' + i).select2();

            // init select2 only inside new row
            $(`#row_${i} .select2`).select2({
                width: '100%'
            });

            // add rules for new row (only if validator exists)
            if ($('#hiraedit').data('validator')) {
                addRiskRowRules(i);
            }


            rowCount++;
        }

         /* REMOVE ROW */
        function remove_row(i) {
            $('#row_' + i).remove();
        }


        /* =========================
         ADD HAZARD
        ========================== */
        function add_hazard(i) {
            $('#hazard_block_' + i).append(`
      <div class="d-flex mb-1 hazard-row">
          <input type="text" name="risk[${i}][hazard_name][]" class="form-control me-1">
          <input type="hidden" name="risk[${i}][haz_hidden_id][]" value="">
          <button type="button" class="btn btn-danger btn-sm"
                  onclick="$(this).closest('.hazard-row').remove()">-</button>
      </div>
    `);

            // add required rule for newly added hazard input
            $(`#hazard_block_${i} input[name="risk[${i}][hazard][]"]:last`).rules("add", {
                required: true,
                messages: {
                    required: "{{ __('hira.val_hazard_required') }}"
                }
            });
        }


        function add_latest_action(i) {
            $('#latest_action_block_' + i).append(`
      <div class="d-flex mb-1">
        <input type="text" name="risk[${i}][latest_action][]" class="form-control me-1">
        <input type="hidden" name="risk[${i}][latest_action_id][]" value="">
        <button type="button" class="btn btn-danger btn-sm"
                onclick="$(this).parent().remove()">-</button>
      </div>
    `);

            $(`#latest_action_block_${i} input[name="risk[${i}][latest_action][]"]:last`).rules("add", {
                required: true,
                messages: {
                    required: "{{ __('hira.val_latest_action_required') }}"
                }
            });
        }

        function add_required_action(i) {
            $('#required_action_block_' + i).append(`
      <div class="d-flex mb-1">
        <input type="text" name="risk[${i}][required_action][]" class="form-control me-1">
        <input type="hidden" name="risk[${i}][required_action_id][]" value="">
        <button type="button" class="btn btn-danger btn-sm"
                onclick="$(this).parent().remove()">-</button>
      </div>
    `);

            $(`#required_action_block_${i} input[name="risk[${i}][required_action][]"]:last`).rules("add", {
                required: true,
                messages: {
                    required: "{{ __('hira.val_required_action_required') }}"
                }
            });
        }


        function getriskmatrix(i) {

            let sev = $('#seve_' + i).val();
            let lik = $('#likel_' + i).val();

            if (sev && lik) {
                $.post("{{ admin_url('hira/getRiskMatrixColor') }}", {
                    seve_val: sev,
                    likel_val: lik,
                    _token: "{{ csrf_token() }}"
                }, function(res) {
                    if (res.status) {
                        $('#risk_val_' + i).val(res.risk_rate);
                        $('#color_' + i).val(res.clr_code);

                        $('#risk_val_show_' + i).html(res.risk_rate);
                        $('#risk_clr_' + i).css('background-color', res.clr_code);
                    }
                }, 'json');
            }
        }

        $(document).on('change', '.recommendation', function() {

            let index = $(this).data('index');
            let value = $(this).val();

            if (value == '2') { // YES
                $('#rec_yes_' + index)
                    .show()
                    .attr('required', true);
            } else {
                $('#rec_yes_' + index)
                    .hide()
                    .val('')
                    .removeAttr('required');
            }
        });

        $(document).ready(function() {

            // Auto-show recommendation YES fields (EDIT MODE)
            $('.recommendation').each(function() {
                let index = $(this).data('index');
                let value = $(this).val();

                if (value == '2') {
                    $('#rec_yes_' + index)
                        .show()
                        .attr('required', true);
                }
            });

        });

        function minOneRow(blockSelector, rowSelector, removeBtnSelector) {

            $(blockSelector).each(function() {

                let $block = $(this);

                // only visible rows
                let $rows = $block.find(rowSelector).filter(':visible');

                // FIRST show all remove buttons
                $rows.find(removeBtnSelector).show();

                // if only one row visible, hide that row’s remove button
                if ($rows.length <= 1) {
                    $rows.first().find(removeBtnSelector).hide();
                }
            });
        }


        $(document).ready(function() {
            minOneRow('[id^="hazard_block_"]', '.hazard-row', '.remove-existing-hazard');
            minOneRow('[id^="latest_action_block_"]', '.latest-action-row', '.remove-existing-latest-action');
            minOneRow('[id^="required_action_block_"]', '.required-row', '.remove-existing-required-action');
        });

        function refreshMinOneButtons() {
            minOneRow('[id^="hazard_block_"]', '.hazard-row', '.remove-existing-hazard');
            minOneRow('[id^="latest_action_block_"]', '.latest-action-row', '.remove-existing-latest-action');
            minOneRow('[id^="required_action_block_"]', '.required-row', '.remove-existing-required-action');
        }

        $(document).ready(function() {
            refreshMinOneButtons();
        });



        //     $(document).on('click', '.remove-existing-hazard', function() {

        //         let row = $(this).closest('.hazard-row');
        //         let hazardId = row.data('id');

        //         row.hide();

        //         // create hidden input to send deleted ID
        //         row.append(`
    //     <input type="hidden"
    //            name="deleted_hazards[]"
    //            value="${hazardId}">
    // `);
        //     });

        //     $(document).on('click', '.remove-existing-latest-action', function() {

        //         let row = $(this).closest('.latest-action-row');
        //         let id = row.data('id');

        //         row.hide();

        //         row.append(`
    //     <input type="hidden"
    //            name="deleted_latest_actions[]"
    //            value="${id}">
    // `);
        //     });

        //     $(document).on('click', '.remove-existing-required-action', function() {

        //         let row = $(this).closest('.required-row');
        //         let id = row.data('id');

        //         row.hide();

        //         row.append(`
    //     <input type="hidden"
    //            name="deleted_requied_actions[]"
    //            value="${id}">
    // `);
        //     });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).on('click', '.remove-existing-hazard', function() {
            let row = $(this).closest('.hazard-row');
            let hazardId = row.data('id');

            Swal.fire({
                title: "{{ __('common.are_you_sure') }}",
                text: "{{ __('hira.swal_will_be_removed') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: "{{ __('common.delete') }}",
                cancelButtonText: "{{ __('common.cancel') }}"
            }).then((result) => {

                if (!result.isConfirmed) return;

                $.ajax({
                    url: "{{ admin_url('hira/hazard_delete') }}",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: hazardId
                    },
                    success: function(res) {
                        if (res.status) {
                            Swal.fire("{{ __('common.delete') }}", res.message, "success");
                            row.remove(); // or row.hide();
                            refreshMinOneButtons();
                        } else {
                            Swal.fire("{{ __('common.warning') }}", "{{ __('common.something_went_wrong') }}", "error");
                        }
                    },
                    error: function() {
                        Swal.fire("{{ __('common.warning') }}", "{{ __('common.tryafter') }}", "error");
                    }
                });

            });
        });
        $(document).on('click', '.remove-existing-latest-action', function() {
            let row2 = $(this).closest('.latest-action-row');
            let laId = row2.data('id');

            Swal.fire({
                title: "{{ __('common.are_you_sure') }}",
                text: "{{ __('hira.swal_will_be_removed') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: "{{ __('common.delete') }}",
                cancelButtonText: "{{ __('common.cancel') }}"
            }).then((result) => {

                if (!result.isConfirmed) return;

                $.ajax({
                    url: "{{ admin_url('hira/latest_action_delete') }}",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: laId
                    },
                    success: function(res) {
                        if (res.status) {
                            Swal.fire("{{ __('common.delete') }}", res.message, "success");
                            row2.remove(); // or row.hide();
                            refreshMinOneButtons();
                        } else {
                            Swal.fire("{{ __('common.warning') }}", "{{ __('common.something_went_wrong') }}", "error");
                        }
                    },
                    error: function() {
                        Swal.fire("{{ __('common.warning') }}", "{{ __('common.tryafter') }}", "error");
                    }
                });

            });
        });
        $(document).on('click', '.remove-existing-required-action', function() {
            let row3 = $(this).closest('.required-row');
            let reqId = row3.data('id');

            Swal.fire({
                title: "{{ __('common.are_you_sure') }}",
                text: "{{ __('hira.swal_will_be_removed') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: "{{ __('common.delete') }}",
                cancelButtonText: "{{ __('common.cancel') }}"
            }).then((result) => {

                if (!result.isConfirmed) return;

                $.ajax({
                    url: "{{ admin_url('hira/req_action_delete') }}",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: reqId
                    },
                    success: function(res) {
                        if (res.status) {
                            Swal.fire("{{ __('common.delete') }}", res.message, "success");
                            row3.remove(); // or row.hide();
                            refreshMinOneButtons();
                        } else {
                            Swal.fire("{{ __('common.warning') }}", "{{ __('common.something_went_wrong') }}", "error");
                        }
                    },
                    error: function() {
                        Swal.fire("{{ __('common.warning') }}", "{{ __('common.tryafter') }}", "error");
                    }
                });

            });
        });


        function ensureMinOneRiskRow() {
            let count = $('#risk_body').find('tr:visible').length;

            if (count <= 1) {
                // hide delete button if only 1 row
                $('#risk_body').find('.remove-risk-row').hide();
            } else {
                $('#risk_body').find('.remove-risk-row').show();
            }
        }

        $(document).ready(function() {
            ensureMinOneRiskRow();
        });


        $(document).on('click', '.remove-risk-row', function() {

            // stop deleting last remaining row
            if ($('#risk_body').find('tr:visible').length <= 1) {
                Swal.fire("{{ __('common.warning') }}", "{{ __('hira.val_min_one_row') }}", "warning");
                return;
            }

            let riskId = $(this).data('risk-id');
            let rowSel = $(this).data('row');
            let $tr = $(rowSel);

            Swal.fire({
                title: "{{ __('common.are_you_sure') }}",
                text: "{{ __('hira.swal_risk_row_delete') }}",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "{{ __('common.delete') }}",
                cancelButtonText: "{{ __('common.cancel') }}"
            }).then((result) => {

                if (!result.isConfirmed) return;

                Swal.fire({
                    title: "{{ __('hira.swal_please_wait') }}",
                    text: "{{ __('hira.swal_deleting') }}",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: "{{ admin_url('hira/risk_delete') }}",
                    type: "POST",
                    dataType: "json",
                    data: {
                        risk_id: riskId
                    },
                    success: function(res) {
                        if (res.status) {
                            $tr.remove();
                            Swal.fire("{{ __('common.delete') }}", res.msg || "{{ __('common.updated_success_msg') }}", "success");
                            ensureMinOneRiskRow();
                        } else {
                            Swal.fire("{{ __('common.warning') }}", res.msg || "{{ __('common.something_went_wrong') }}", "error");
                        }
                    },
                    error: function() {
                        Swal.fire("{{ __('common.warning') }}", "{{ __('common.tryafter') }}", "error");
                    }
                });
            });
        });
    </script>
@endpush