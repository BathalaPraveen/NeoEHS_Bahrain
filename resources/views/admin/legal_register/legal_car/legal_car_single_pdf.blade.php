@extends('admin.layouts.pdf-layout')

@section('pdf')
    <div style="width: 100%;">
        {{-- Header --}}
        <table style="width: 100%; padding: 10px; border-collapse: collapse;">
            <tr>
                <td style="padding: 5px 0px; text-align: left; " class="container-bg">
                    Legal CAR Information
                </td>
            </tr>
        </table>

        <table style="width: 100%; border-collapse: collapse; padding: 10px;" class="view-border">
            @php
                $labelStyle = 'width: 25%; padding: 5px; font-weight: bold; background-color: #f2f2f2;';
                $valueStyle = 'width: 25%; padding: 5px;';
            @endphp

            <tr>
                <td style="{{ $labelStyle }}">Legal CAR ID</td>
                <td style="{{ $valueStyle }}">{{ $legal_car->auto_id }}</td>
                <td style="{{ $labelStyle }}">Legal Form Auto ID</td>
                <td style="{{ $valueStyle }}">{{ $legal_car->legal_form_auto_id }}</td>
            </tr>

            <tr>
                <td style="{{ $labelStyle }}">Act Name</td>
                <td colspan="3" style="{{ $valueStyle }}">{{ getActname($legal_car->legal_act_name_id) }}</td>
            </tr>

            <tr>
                <td style="{{ $labelStyle }}">Business Unit</td>
                <td colspan="3" style="{{ $valueStyle }}">{{ getBusinessUnit($legal_car->bu_id) }}</td>
            </tr>


            @if ($legal_car->bu_id == RAPID_RAIL)
                <tr>
                    <td style="{{ $labelStyle }}">Line</td>
                    <td style="{{ $valueStyle }}">{{ getLineNamebyId($legal_car->line_id) }}</td>
                    <td style="{{ $labelStyle }}">Type</td>
                    <td style="{{ $valueStyle }}">{{ getTypeNamebyId($legal_car->type_id) }}</td>
                </tr>
                <tr>
                    <td style="{{ $labelStyle }}">Sub Location</td>
                    <td colspan="3" style="{{ $valueStyle }}">{{ getSubLocationName($legal_car->sub_location_id) }}
                    </td>
                </tr>
            @else
                <tr>
                    <td style="{{ $labelStyle }}">Location</td>
                    <td colspan="3" style="{{ $valueStyle }}">{{ getLocationName($legal_car->location_id) }}</td>
                </tr>
            @endif

            <tr>
                <td style="{{ $labelStyle }}">Department</td>
                <td style="{{ $valueStyle }}">{{ getDepartmentname($legal_car->department_id) }}</td>
                <td style="{{ $labelStyle }}">Non Conformance</td>
                <td style="{{ $valueStyle }}">{{ getNonConformanceName($legal_car->legal_nonConformance_id) }}</td>
            </tr>

            <tr>
                <td style="{{ $labelStyle }}">Remark</td>
                <td colspan="3" style="{{ $valueStyle }}">{{ $legal_car->legal_remarks }}</td>
            </tr>

            <tr>
                <td style="{{ $labelStyle }}">Issued By</td>
                <td style="{{ $valueStyle }}">{{ getUsername($legal_car->act_issued_by) }}</td>
                <td style="{{ $labelStyle }}">Issue Date</td>
                <td style="{{ $valueStyle }}">{{ Displaydateformat($legal_car->act_issue_date) }}</td>
            </tr>

            <tr>
                <td style="{{ $labelStyle }}">Targeted Date</td>
                <td colspan="3" style="{{ $valueStyle }}">{{ Displaydateformat($legal_car->legal_targeted_date) }}
                </td>
            </tr>
        </table>


        @if ($legal_car->legal_car_status != LEGAL_CAR_PENDING)
            <div class="p-4 border rounded" style="margin-bottom:15px;">
                <table style="width: 100%; padding: 10px; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 5px 0px; text-align: left;" class="container-bg">
                            Assign Person Information
                        </td>
                    </tr>
                </table>

                <table style="width: 100%; border-collapse: collapse; padding: 10px;" class="view-border mt-3">
                    @php
                        $labelStyle = 'width: 25%; padding: 5px; font-weight: bold; background-color: #f2f2f2;';
                        $valueStyle = 'width: 25%; padding: 5px;';
                    @endphp

                    <tr>
                        <td style="{{ $labelStyle }}">Status</td>
                        <td colspan="3" style="{{ $valueStyle }}">{{ getAcceptStatus($legal_car->accept_status) }}
                        </td>
                    </tr>

                    @if ($legal_car->accept_status == 1)
                        <tr>
                            <td style="{{ $labelStyle }}">Assign Person</td>
                            <td style="{{ $valueStyle }}">{{ getUserName($legal_car->pic) }}</td>
                        </tr>
                        <tr>
                            <td style="{{ $labelStyle }}">Target Date</td>
                            <td style="{{ $valueStyle }}">{{ Displaydateformat($legal_car->pic_targeted_date) }}</td>
                        </tr>
                    @else
                        <tr>
                            <td style="{{ $labelStyle }}">Uploads</td>
                            <td colspan="3" style="{{ $valueStyle }}">
                                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                    @foreach ($legal_car_evidance as $upload)
                                        @if (in_array(strtolower($upload->file_extension), ['jpg', 'jpeg', 'png', 'gif']))
                                            <a href="{{ asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name) }}"
                                                target="_blank">
                                                <img src="{{ asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name) }}"
                                                    alt="Uploaded Image" width="100" height="75"
                                                    style="object-fit: cover; border: 1px solid #ccc;">
                                            </a>
                                        @else
                                            <a href="{{ asset('storage/uploads/legal_register/legal_car/evidence_upload/' . $upload->file_name) }}"
                                                target="_blank" download="{{ $upload->file_original_name }}"
                                                style="display: block; margin-bottom: 5px;">
                                                {{ $upload->file_original_name }}
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @endif

                    <tr>
                        <td style="{{ $labelStyle }}">Remarks</td>
                        <td colspan="3" style="{{ $valueStyle }}">{{ $legal_car->remarks }}</td>
                    </tr>
                </table>
            </div>
        @endif



        @if (count($status_log) > 0)
            <table style="width: 100%; padding: 10px; border-collapse: collapse;">
                <tr>
                    <td style="padding: 5px 0px; text-align: left;" class="container-bg">
                        Approval Log
                    </td>
                </tr>
            </table>


            <table style="width: 100%; border-collapse: collapse; margin-top: 10px;" class="view-border">
                <thead style="background-color: #cfe2ff; font-weight: bold;">
                    <tr>
                        <th style="padding: 8px; border: 1px solid #dee2e6;">Sno</th>
                        <th style="padding: 8px; border: 1px solid #dee2e6;">Status</th>
                        <th style="padding: 8px; border: 1px solid #dee2e6;">Action Taken By</th>
                        <th style="padding: 8px; border: 1px solid #dee2e6;">Remarks</th>
                        <th style="padding: 8px; border: 1px solid #dee2e6;">Action Taken At</th>
                    </tr>
                </thead>
                <tbody>
                    @php $i = 1; @endphp
                    @foreach ($status_log as $status)
                        <tr>
                            <td style="padding: 8px; border: 1px solid #dee2e6;">{{ $i }}</td>
                            <td style="padding: 8px; border: 1px solid #dee2e6;">{!! DisplayLegalCARStatus($status->legal_car_status) !!}</td>
                            <td style="padding: 8px; border: 1px solid #dee2e6;">{{ getUsername($status->created_by) }}
                            </td>
                            <td style="padding: 8px; border: 1px solid #dee2e6;">{{ $status->remarks }}</td>
                            <td style="padding: 8px; border: 1px solid #dee2e6;">
                                {{ Displaydateformat($status->created_at) }}</td>
                        </tr>
                        @php $i++; @endphp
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

                <table style="width: 100%; padding: 10px; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 5px 0px; text-align: left;" class="container-bg">
                            Responsible Person Action
                        </td>
                    </tr>
                </table>


                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;" class="view-border">
                    @php
                        $labelStyle = 'width: 25%; padding: 5px; font-weight: bold; background-color: #f2f2f2;';
                        $valueStyle = 'width: 75%; padding: 5px;';
                    @endphp

                    <tr>
                        <td style="{{ $labelStyle }}">Action</td>
                        <td style="{{ $valueStyle }}">{{ $legal_car->res_action == 1 ? 'Accepted' : 'Rejected' }}</td>
                    </tr>
                    <tr>
                        <td style="{{ $labelStyle }}">Remarks</td>
                        <td style="{{ $valueStyle }}">{{ $legal_car->res_action_remarks }}</td>
                    </tr>
                </table>
            </div>
        @endif

        @if (
            $legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_PENDING ||
                $legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_APPROVED)
            <div class="p-4 border rounded" style="margin-bottom:15px;">
                <table style="width: 100%; padding: 10px; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 5px 0px; text-align: left;" class="container-bg">
                            Uploads
                        </td>
                    </tr>
                </table>

                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;" class="view-border">
                    @php
                        $labelStyle = 'width: 25%; padding: 5px; font-weight: bold; background-color: #f2f2f2;';
                        $valueStyle = 'width: 75%; padding: 5px;';
                    @endphp

                    <tr>
                        <td style="{{ $labelStyle }}">Uploaded Files</td>
                        <td style="{{ $valueStyle }}">
                            <div class="row">
                                @foreach ($legal_car_resAction as $upload)
                                    <div class="col-md-3 mb-3 d-flex flex-column">
                                        @if (in_array(strtolower($upload->file_extension), ['jpg', 'jpeg']))
                                            <div class="fileinput-preview img-thumbnail"
                                                style="width: auto; height: auto; padding: 5px;">
                                                <a href="{{ asset('storage/uploads/legal_register/legal_car/responsible_person_upload/' . $upload->file_name) }}"
                                                    target="_blank">
                                                    <img src="{{ asset('storage/uploads/legal_register/legal_car/responsible_person_upload/' . $upload->file_name) }}"
                                                        alt="Uploaded Image"
                                                        style="width: 100px; height: auto; float: left; margin-right: 10px; object-fit: contain;">
                                                </a>
                                            </div>
                                        @else
                                            <a href="{{ asset('storage/uploads/legal_register/legal_car/responsible_person_upload/' . $upload->file_name) }}"
                                                target="_blank" download="{{ $upload->file_original_name }}"
                                                class="file-link">
                                                {{ $upload->file_original_name }}
                                            </a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </td>
                    </tr>


                    <tr>
                        <td style="{{ $labelStyle }}">Remarks</td>
                        <td style="{{ $valueStyle }}">{{ $legal_car->res_feedback_remarks }}</td>
                    </tr>
                </table>
            </div>
        @endif


        @if ($legal_car->legal_car_status == LEGAL_CAR_FINAL_APPROVAL_APPROVED)
            <input type="hidden" name="id" id="id" value="{{ encryptId($legal_car->id) }}">

            <div class="p-4 border rounded" style="margin-bottom:15px;">

                <table style="width: 100%; padding: 10px; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 5px 0px; text-align: left;" class="container-bg">
                            Final Approval
                        </td>
                    </tr>
                </table>


                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;" class="view-border">
                    @php
                        $labelStyle = 'width: 25%; padding: 5px; font-weight: bold; background-color: #f2f2f2;';
                        $valueStyle = 'width: 75%; padding: 5px;';
                    @endphp

                    <tr>
                        <td style="{{ $labelStyle }}">Remarks</td>
                        <td style="{{ $valueStyle }}">{{ $legal_car->final_remarks }}</td>
                    </tr>
                </table>
            </div>
        @endif

    </div>
@endsection
