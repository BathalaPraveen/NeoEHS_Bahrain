@extends('admin.layouts.layout')
@section('title', 'Project Acknowldgement')
@section('pageurl', admin_url('project_management/project/list'))
@push('style')
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #obs_assigner_target_date:disabled,
        #fk_obs_so_datetime:disabled {
            background-color: #e9ecef !important;
            color: #495057;
            opacity: 1;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
        }

        .btn-info,
        .btn-success,
        .btn-danger {
            border-radius: 7px;
            color: white;
        }

        .btn-success {
            background-color: rgb(40, 167, 69);
        }

        .btn-success:hover,
        .btn-success:focus {
            background-color: rgb(40, 167, 69);
        }

        .btn-danger {
            background-color: rgb(220, 53, 69);
        }

        .btn-danger:hover,
        .btn-danger:focus {
            background-color: rgb(220, 53, 69);
        }
    </style>
@endpush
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
                            <li class="breadcrumb-item" aria-current="page">Project Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('project_management/project/list') }}">Project List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Project Acknowldgement</li>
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
                                            <h5 class="card-title">Project Acknowldgement</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('project_management/project/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="col-12">
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>Project
                                                Details</h5>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <table class="table " style="width: 100%; margin-bottom: 0;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;"><b>Project ID</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ $ProjectData->project_unique_id }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>Reporter
                                                                    Name</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getUsername($ProjectData->reporter_id) }}

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;"><b>Reporter's
                                                                    Designation</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getUserdesignation($ProjectData->designation) }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>Created Date
                                                                    and Time
                                                                </b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ Displaydatetimeformat($ProjectData->created_date_time) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;"><b>Company
                                                                    Name</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getCompanyname($ProjectData->company_id) }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>Location
                                                                    Name</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getLocationname($ProjectData->location_id) }}
                                                            </td>

                                                        </tr>

                                                        <tr>
                                                            <td style="width: 20%; text-align: left;"><b>Unit
                                                                    Name</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getUnitname($ProjectData->plant_id) }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>Department
                                                                    Name</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getDepartment($ProjectData->department) }}
                                                            </td>
                                                        </tr>
                                                        <td style="width: 20%; text-align: left;"><b>Department</b></td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $ProjectData->department_groups))) }}
                                                        </td>

                                                        <td style="width: 20%; text-align: left;"><b>Employee List</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $ProjectData->team_members))) }}
                                                        </td>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;"><b>Start Date</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ Displaydateformat($ProjectData->sdate) }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>End Date</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ Displaydateformat($ProjectData->edate) }}
                                                            </td>

                                                        </tr>

                                                        <tr>
                                                            <td style="width: 20%; text-align: left;"><b>Project
                                                                    Description</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td colspan="4" style="width: 25%; text-align: left;">
                                                                {!! $ProjectData->project_description !!}
                                                            </td>

                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            @php
                                                $found = false;
                                            @endphp

                                            @foreach ($acknowldegeData['data'] as $attendance)
                                                @if ($attendance->employee_id == $empId)
                                                    @php
                                                        $found = true;
                                                        $ackStatus = $attendance->acknowledge_status;
                                                        $statusText =
                                                            $ackStatus === 'Y'
                                                                ? 'Approved'
                                                                : ($ackStatus === 'N'
                                                                    ? 'Rejected'
                                                                    : '');
                                                        $statusColor =
                                                            $ackStatus === 'Y'
                                                                ? 'green'
                                                                : ($ackStatus === 'N'
                                                                    ? 'red'
                                                                    : '');
                                                    @endphp

                                                    @if ($ackStatus === 'P')
                                                        {{-- Show the form only for this employee with pending status --}}
                                                        <form
                                                            action="{{ admin_url('project_management/acknowldge/submit') }}"
                                                            method="POST" id="ackForm">
                                                            @csrf
                                                            <input type="hidden" name="project_id"
                                                                value="{{ $ProjectData->project_id }}">
                                                            <input type="hidden" name="employee_id"
                                                                value="{{ $empId }}">

                                                            <div
                                                                class="p-2 bg-success bg-opacity-10 text-dark rounded form-check">
                                                                <input type="checkbox" id="declarationCheckbox"
                                                                    style="transform: scale(1.5); margin: 0px 10px;">
                                                                <span style="font-size: 1.25rem;">
                                                                    I hereby accept your kind invitation and confirm
                                                                    that I will be attending it on the given day.
                                                                </span>
                                                            </div>

                                                            <div id="error-message" style="color: red; display: none;">
                                                                This field is required.</div>

                                                            <div class="row justify-content-center mt-3">
                                                                <div class="col-auto">
                                                                    <input type="submit" class="btn btn-success"
                                                                        name="accept" value="Accept">
                                                                </div>
                                                                <div class="col-auto mx-2">
                                                                    <input type="button" class="btn btn-danger"
                                                                        id="rejectButton" value="Reject">
                                                                </div>
                                                            </div>
                                                        </form>
                                                    @else
                                                        {{-- Show status if already approved/rejected --}}
                                                        <span style="color:rgb(0, 59, 126)" class="m-3 h5">
                                                            Acknowledge Status:
                                                            <span
                                                                style="color: {{ $statusColor }}">{{ $statusText }}</span>
                                                        </span>
                                                    @endif
                                                @break
                                            @endif
                                        @endforeach

                                        @if (!$found)
                                            <span class="text-danger">No acknowledgement data found for this
                                                employee.</span>
                                        @endif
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
@stop
@push('script')
<script type="text/javascript">
    $(document).ready(function() {
        $('#declarationCheckbox').on('click', function() {
            toggleRejectButton();
        });

        function toggleRejectButton() {
            const checkbox = $('#declarationCheckbox');
            const rejectButton = $('#rejectButton');

            if (checkbox.is(':checked')) {
                rejectButton.prop('disabled', true).css('cursor', 'not-allowed');
            } else {
                rejectButton.prop('disabled', false).css('cursor', 'pointer');
            }
        }

        let actionType = '';

        $('input[name="accept"]').on('click', function() {
            actionType = 'approve';
        });

        $('#rejectButton').on('click', function() {
            actionType = 'reject';
            submitForm();
        });

        $('#ackForm').on('submit', function(event) {
            event.preventDefault();
            if (!validateForm()) {
                return;
            }
            submitForm();
        });

        function submitForm() {
            var formData = $('#ackForm').serialize();
            formData += '&actionType=' + actionType;

            const formAction = $('#ackForm').attr('action');


            $.ajax({
                url: formAction,
                type: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Acknowledgement Submitted successfully',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Something went wrong',
                        icon: 'error',
                        confirmButtonText: 'Try Again'
                    });
                }
            });
        }

        function validateForm() {
            const checkbox = $('#declarationCheckbox');
            const errorMessage = $('#error-message');

            if (!checkbox.is(':checked')) {
                errorMessage.show();
                return false;
            } else {
                errorMessage.hide();
                return true;
            }
        }
    });
</script>
@endpush
