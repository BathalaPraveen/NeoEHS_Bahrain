@extends('admin.layouts.layout')
@section('title', 'View Policy Details')
@section('pageurl', admin_url('policy/policylist/view'))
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
                            <li class="breadcrumb-item">Policy Management</li>
                            <li class="breadcrumb-item"><a href="{{ admin_url('policy/policylist') }}"
                                    class="">Policy</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Policy View</li>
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
                                            <h5 class="card-title">View Policy Details</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('policy/policylist') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                @php
                                    $url = '';
                                    if (isset($PolicyData)) {
                                        if ($PolicyData->operational_status == 1) {
                                            $url = 'policy/policylist/report/submit';
                                        }
                                    }
                                    $Permission = PERMIS;
                                @endphp
                               <form method="POST" id="policy_form"
                                    action="{{ admin_url($url) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="card">
                                        <div class="card-body ">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>Operating Management Details</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Company Name</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getCompanyname(isset($PolicyData->company_id) ? $PolicyData->company_id : '-') }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Location Name</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getLocationname(isset($PolicyData->location_id) ? $PolicyData->location_id : '-') }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Unit
                                                                                    Name</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getUnitname(isset($PolicyData->unit_id) ? $PolicyData->unit_id : '-') }}
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Department Name</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getDepartment(isset($PolicyData->department_id) ? $PolicyData->department_id : '-') }}
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>Policy Details</b>
                                                        </div>
                                                        <input type="hidden" name="mainid" id="mainid"
                                                            value="{{ $PolicyData->id }}">
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Policy ID</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $PolicyData->unique_id }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Policy Name</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $PolicyData->policy_name ?: '-' }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Policy Type</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getpolicytype($PolicyData->policy_type) ?: '-' }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Policy
                                                                                    Date</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $PolicyData->policy_date ?: '-' }}
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>category</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                {{ getpolcat($PolicyData->category) ?: '-' }}
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Policy Description</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                {{ strip_tags($PolicyData->policy_des) ?: '-' }}
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Create New Policy</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                {{ strip_tags($PolicyData->newpolicy) ?: '-' }}
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        @if ($VersionData->isNotEmpty())
                                                            <div class="mt-4">
                                                                <div class="container-bg p-9 mb-2">
                                                                    <b>Policy Versions</b>
                                                                </div>
                                                                <div class="table-responsive">
                                                                    <table
                                                                        class="table table-bordered align-middle text-center">
                                                                        <thead class="table-light">
                                                                            <tr>
                                                                                <th style="width: 20%">File</th>
                                                                                <th style="width: 15%">Version</th>
                                                                                <th style="width: 35%">Description</th>
                                                                                <th style="width: 15%">Uploaded On</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach ($VersionData as $version)
                                                                                @php
                                                                                    $filePath = !empty(
                                                                                        $version->policy_versi_file_path
                                                                                    )
                                                                                        ? asset(
                                                                                            $version->policy_versi_file_path,
                                                                                        )
                                                                                        : null;
                                                                                    $ext = strtolower(
                                                                                        $version->policy_versi_file_ext ??
                                                                                            '',
                                                                                    );
                                                                                    $isImage = in_array($ext, [
                                                                                        'jpg',
                                                                                        'jpeg',
                                                                                        'png',
                                                                                        'gif',
                                                                                        'webp',
                                                                                        'jfif',
                                                                                    ]);
                                                                                    $isPdf = $ext === 'pdf';
                                                                                @endphp
                                                                                <tr>
                                                                                    <td>
                                                                                        @if ($filePath && $isImage)
                                                                                            <a data-fancybox="versions"
                                                                                                href="{{ $filePath }}">
                                                                                                <img src="{{ $filePath }}"
                                                                                                    style="max-width:120px; max-height:80px; object-fit:contain;"
                                                                                                    class="img-thumbnail">
                                                                                            </a>
                                                                                            @elseif($filePath && $isPdf)
                                                                                            <a href="{{ $filePath }}"
                                                                                                target="_blank"
                                                                                                class="btn btn-sm btn-info">
                                                                                                View PDF
                                                                                            </a>
                                                                                        @else
                                                                                            <img src="{{ asset('assets/images/photo.png') }}"
                                                                                                style="max-width:120px; max-height:80px;"
                                                                                                class="img-thumbnail">
                                                                                        @endif
                                                                                    </td>
                                                                                    <td>
                                                                                        {{ getpolversion($version->version) ?? '-' }}
                                                                                    </td>
                                                                                    <td class="text-start">
                                                                                        {{ $version->version_desc ?: '-' }}
                                                                                    </td>
                                                                                    <td>
                                                                                        {{ DBdateformat($version->created_at) }}
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        @endif
                                                        {{-- @dd($VersionData); --}}
                                                        @if ($referenceimage->isNotEmpty())
                                                            <div class="mt-4">
                                                                <div class="container-bg p-9">
                                                                    <b>Reference Images</b>
                                                                </div>
                                                                <div class="row g-3">
                                                                    @foreach ($referenceimage as $images)
                                                                        @php
                                                                            $fileFullpath = !empty(
                                                                                $images->policy_ref_file_path
                                                                            )
                                                                                ? asset($images->policy_ref_file_path)
                                                                                : null;
                                                                            $extension = strtolower(
                                                                                $images->policy_ref_file_ext ?? '',
                                                                            );
                                                                        @endphp
                                                                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                                                            <div
                                                                                class="border rounded p-2 text-center h-100 bg-light d-flex align-items-center justify-content-center">
                                                                                @if ($fileFullpath && in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'jfif']))
                                                                                    <a data-fancybox="gallery"
                                                                                        href="{{ $fileFullpath }}">
                                                                                        <img src="{{ $fileFullpath }}"
                                                                                            class="img-fluid"
                                                                                            style="max-height:150px; object-fit:contain;"
                                                                                            alt="Machine Image">
                                                                                    </a>
                                                                                @else
                                                                                    <img src="{{ asset('assets/images/photo.png') }}"
                                                                                        class="img-fluid"
                                                                                        style="max-height:150px;"
                                                                                        alt="No Image">
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                      @if ($approvelog->count() > 0)
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Approval Details</b>
                                                            </div>
                                                            <div class="card-body p-0 ">
                                                                @foreach ($approvelog as $data)
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table mt-2"
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Status</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        @if ($data->approval_type_id == 1)
                                                                                            <span
                                                                                                class="badge bg-success">Approved</span>
                                                                                        @else
                                                                                            <span
                                                                                                class="badge bg-danger">Rejected</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Approved/Rejected Date & Time</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ Displaydatetimeformat($data->fk_uh_datetime) ?? '-' }}
                                                                                    </td>
                                                                                </tr>

                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Approved/Rejected By</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;" colspan="4">
                                                                                        {{ getUsername($data->fk_uh_login_id) ?? '-' }}
                                                                                    </td>

                                                                                </tr>
                                                                                @if ($data->approval_type_id == 2)
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>Rejected for Reason</b>
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :
                                                                                        </td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            {{ $data->fk_uh_rej_desc }}
                                                                                        </td>
                                                                                    </tr>
                                                                                @endif

                                                                                @if ($data->approval_type_id == 1)
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>Approved Reason</b>
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :
                                                                                        </td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            {{ $data->fk_uh_app_desc }}
                                                                                        </td>
                                                                                    </tr>
                                                                                @endif
                                                                                </td>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @if (
                                                        (in_array((int) $user_type, $Permission['approve']) || in_array((int) $user_type, $Permission['view_supadmin'])) &&
                                                            $PolicyData->operational_status == 1)
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b> Approve Details</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Name</label>
                                                                            <input type="text" readonly name="so_name"
                                                                                id='so_name' class="form-control"
                                                                                value="{{ getUsername($user_id) }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Designation</label>
                                                                            <input type="text" readonly
                                                                                name="desg_name" id='desg_name'
                                                                                class="form-control"
                                                                                value="{{ getDesignationname($user->designation_id) }}">
                                                                        </div>
                                                                        <input type="hidden" name="desg_id"
                                                                            id="desg_id"
                                                                            value="{{ $user->designation_id }}">
                                                                        <input type="hidden" name="role"
                                                                            id="role" value="{{ $user_type }}">
                                                                        <input type="hidden" name="reported_by"
                                                                            id="reported_by" value="{{ $user_id }}">
                                                                        <input type="hidden" name="scheduled_by"
                                                                            id="scheduled_by"
                                                                            value="{{ $PolicyData->reported_by }}">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Date and
                                                                                Time</label>
                                                                            <input type="text" id="planthd_so_datetime"
                                                                                name="planthd_so_datetime"
                                                                                value="{{ Displaydatetimeformat(now()) }}"
                                                                                disabled class="form-control datepicker">
                                                                            <input type="hidden" name="datetime"
                                                                                id="datetime"
                                                                                value="{{ Displaydatetimeformat(now()) }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Reason</label>
                                                                            <textarea id="approve_des" class="form-control" name='approve_des' rows="4" cols="4"></textarea>
                                                                            <span class="text-danger approve_des"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group m-t-10" style="text-align: center;">
                                                                <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                    <input type="submit" class="btn btn-success "
                                                                        name="approve" value="Approve" />
                                                                    <input type="submit" class="btn btn-danger "
                                                                        name="reject" value="Reject" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif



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
@stop
@push('script')
    <script type="text/javascript" nonce="projectcab">
        $(document).ready(function() {
            $(document).on('submit', '#policy_form', function(e) {
                e.preventDefault();
            });
            $('#policy_form').validate({
                rules: {
                    approve_des: {
                        required: true,
                    },
                },
                messages: {
                    approve_des: {
                        required: "Reason is required",
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    if ($(form).valid()) {
                        form
                            .submit();
                    }
                    return false;
                }
            });
        });
    </script>
@endpush
