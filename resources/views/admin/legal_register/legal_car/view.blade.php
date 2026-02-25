@extends('admin.layouts.layout')
@section('title', 'Legal Register Car View')
@section('pageurl', admin_url('legal-register/legal-register-car/approval'))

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
                            <li class="breadcrumb-item" aria-current="page">Legal Register </li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register Car</li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Register Car View</li>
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
                                            <h5 class="card-title">Legal CAR View</h5>
                                        </div>
                                        <div class="ms-auto">


                                            <x-button-back
                                                href="{{ admin_url('legal-register/legal-register-car/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />

                                <div class="p-4 border rounded" style="margin-bottom:15px;">
                                    <div class="row g-3">

                                        <div class="container-bg">
                                            <h5>Legal CAR Information</h5>
                                        </div>

                                        <div class="row g-3" style="margin-top: 15px">
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Legal CAR
                                                    ID</label>
                                                <div>{{ $legal_car->auto_id }}</div>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Legal Form Auto
                                                    ID</label>
                                                <div>{{ $legal_car->legal_form_auto_id }}</div>
                                            </div>
                                            
                                              <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Act Name
                                                    </label>
                                                <div>{{ getActname($legal_car->legal_act_name_id) }}</div>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label font-weight-bold">Business
                                                    Unit</label>
                                                <div>{{ getBusinessUnit($legal_car->bu_id) }}
                                                </div>
                                            </div>
                                            @if ($legal_car->bu_id == RAPID_RAIL)
                                                <div class="col-md-4 form-input">
                                                    <label for="" class="form-label font-weight-bold">Line</label>
                                                    <div>{{ getLineNamebyId($legal_car->line_id) }}
                                                    </div>
                                                </div>
                                                <div class="col-md-4 form-input">
                                                    <label for="" class="form-label font-weight-bold">Type</label>
                                                    <div>{{ getTypeNamebyId($legal_car->type_id) }}
                                                    </div>
                                                </div>
                                                <div class="col-md-4 form-input">
                                                    <label for="" class="form-label font-weight-bold">Sub
                                                        Location</label>
                                                    <div>
                                                        {{ getSubLocationName($legal_car->sub_location_id) }}
                                                    </div>
                                                </div>
                                            @else
                                                <div class="col-md-4 form-input">
                                                    <label for=""
                                                        class="form-label font-weight-bold">Location</label>
                                                    <div>{{ getLocationName($legal_car->location_id) }}
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Department </label>
                                                <div>{{ getDepartmentname($legal_car->department_id) }}
                                                </div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Non Conformance
                                                </label>
                                                <div>
                                                    {{ getNonConformanceName($legal_car->legal_nonConformance_id) }}
                                                </div>
                                            </div>
                                            <div class="col-md-12 form-input">
                                                <label for="" class="form-label">Remark</label>
                                                <div>{{ $legal_car->legal_remarks }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Issued by</label>
                                                <div>{{ getUsername($legal_car->act_issued_by) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Issue Date</label>
                                                <div>{{ Displaydateformat($legal_car->act_issue_date) }}
                                                </div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label for="" class="form-label">Targeted Date</label>
                                                <div>
                                                    {{ Displaydateformat($legal_car->legal_targeted_date) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if ($legal_car->legal_car_status != LEGAL_CAR_PENDING)

                                    <div class="p-4 border rounded" style="margin-bottom:15px;">
                                        <div class="row g-3">

                                            <div class="container-bg">
                                                <h5>Assign Person Information</h5>
                                            </div>

                                            <div class="col-md-4 form-input mb-3">
                                                <label for="" class="form-label">Status</label>
                                                <p>{{ getAcceptStatus($legal_car->accept_status) }}</p>

                                            </div>

                                            <div class="row mb-3 {{ $legal_car->accept_status == 1 ? '' : 'd-none' }}">
                                                <div class="col-md-4 form-input mb-3">
                                                    <label for="" class="form-label">Assign
                                                        Person</label>
                                                    <p>{{ getUserName($legal_car->pic) }}</p>

                                                </div>
                                                <div class="col-md-4 form-input mb-3">
                                                    <label for="" class="form-label">Target
                                                        Date</label>
                                                    <p>{{ Displaydateformat($legal_car->pic_targeted_date) }}</p>
                                                </div>
                                            </div>

                                            <div class="row mb-3 {{ $legal_car->accept_status == 1 ? 'd-none' : '' }}">
                                                <div class="row g-3">
                                                    <div class="container-bg"
                                                        style="display: flex; justify-content: space-between; align-items: center;">
                                                        <h5>Uploads</h5>
                                                    </div>
                                                </div>

                                                <div class="row" style="margin-bottom:15px;">
                                                    @foreach ($legal_car_evidance as $upload)
                                                        <div class="col-md-3 mb-3 d-flex flex-column">
                                                            @if (in_array(strtolower($upload->file_extension), ['jpg', 'jpeg', 'png', 'gif']))
                                                                <div class="fileinput-preview img-thumbnail"
                                                                    style="width: 150px; height: 150px; display: flex; justify-content: center; align-items: center; flex-direction: column;">
                                                                    <a href="{{ asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name) }}"
                                                                        target="_blank">
                                                                        <img src="{{ asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name) }}"
                                                                            alt="Uploaded Image"
                                                                            style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                                    </a>

                                                                </div>
                                                            @else
                                                                <a href="{{ asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name) }}"
                                                                    target="_blank"
                                                                    download="{{ $upload->file_original_name }}"
                                                                    class="file-link">
                                                                    {{ $upload->file_original_name }}
                                                                </a>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <div class="col-md-12 form-input mb-3">
                                                <label for="" class="form-label">Remarks</label>
                                                <p>{{ $legal_car->remarks }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if (count($status_log) > 0)

                                    <div class="container-bg">
                                        <h5>Approval Log</h5>
                                    </div>
                                    <table class="table table-bordered table-hover table-striped align-middle mb-3">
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
                                            @foreach ($status_log as $status)
                                                <tr>
                                                    <td>{{ $i }}</td>
                                                    <td>{!! DisplayLegalCARStatus($status->legal_car_status) !!}</td>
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

                                @endif

                                @if (
                                    $legal_car->legal_car_status != LEGAL_CAR_PENDING &&
                                        $legal_car->legal_car_status != LEGAL_CAR_RES_ACTION_PENDING &&
                                        $legal_car->legal_car_status != LEGAL_CAR_IRRELEVENT &&
                                        $legal_car->legal_car_status != LEGAL_CAR_DUPLICATE)
                                    <div class="p-4 border rounded" style="margin-bottom:15px;">
                                        <div class="row g-3">

                                            <div class="container-bg">
                                                <h5>Responsible Person Action</h5>
                                            </div>

                                            <p>{{ $legal_car->res_action == 1 ? 'Accepted' : 'Rejected' }}</p>

                                            <div class="col-md-12 form-input mb-3">
                                                <label for="" class="form-label">Remarks</label>
                                                <p>{{ $legal_car->res_action_remarks }}</p>
                                            </div>
                                @endif

                                @if (
                                    $legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_PENDING ||
                                        $legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_APPROVED)
                                    <div class="row mb-3">
                                        <div class="row g-3">
                                            <div class="container-bg"
                                                style="display: flex; justify-content: space-between; align-items: center;">
                                                <h5>Uploads</h5>
                                            </div>
                                        </div>

                                        <div class="row fileuploadrow-resAction">
                                            @foreach ($legal_car_resAction as $upload)
                                                <div class="col-md-3">
                                                    <div class="fileinput fileinput-new" data-provides="fileinput">
                                                        <div class="fileinput-preview img-thumbnail"
                                                            data-trigger="fileinput"
                                                            style="width: 200px; height: 150px; display: flex; justify-content: center; align-items: center; flex-direction: column;">
                                                            @if (in_array(strtolower($upload->file_extension), ['jpg', 'jpeg']))
                                                                <img src="{{ asset('storage/uploads/legal_register/legal_car/responsible_person_upload/' . $upload->file_name) }}"
                                                                    alt="Uploaded Image"
                                                                    style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                            @else
                                                                <a href="{{ asset('storage/uploads/legal_register/legal_car/responsible_person_upload/' . $upload->file_name) }}"
                                                                    target="_blank"
                                                                    download="{{ $upload->file_original_name }}"
                                                                    class="file-link">{{ $upload->file_original_name }}</a>
                                                            @endif
                                                        </div>
                                                    </div>

                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="col-md-12 form-input mb-3">
                                        <label for="" class="form-label require">Remarks</label>
                                        <p>{{ $legal_car->res_feedback_remarks }}</p>
                                    </div>

                                @endif

                                @if ($legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_APPROVED)
                                    <input type="hidden" name="id" id="id"
                                        value="{{ encryptId($legal_car->id) }}">
                                    <div class="p-4 border rounded" style="margin-bottom:15px;">
                                        <div class="row g-3">

                                            <div class="container-bg">
                                                <h5>Final Approval</h5>
                                            </div>

                                            <div class="col-md-12 form-input mb-3">
                                                <label for="" class="form-label">Remarks</label>
                                                <p>{{ $legal_car->final_remarks }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
@stop

@push('script')
    <script></script>
@endpush
