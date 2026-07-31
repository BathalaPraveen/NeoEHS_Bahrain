@extends('admin.layouts.layout')
@section('title', __('policy.view_policy_details'))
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
                            <li class="breadcrumb-item">{{ __('policy.policy_management') }}</li>
                            <li class="breadcrumb-item"><a href="{{ admin_url('policy/policylist') }}"
                                    class="">Policy</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('policy.policy_view') }}</li>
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
                                            <h5 class="card-title">{{ __('policy.view_policy_details') }}</h5>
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
                                                            <b>{{ __('common.operating_management_details') }}</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.company_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getCompanyname(isset($PolicyData->company_id) ? $PolicyData->company_id : '-') }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.loc_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getLocationname(isset($PolicyData->location_id) ? $PolicyData->location_id : '-') }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.unit_name') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getUnitname(isset($PolicyData->unit_id) ? $PolicyData->unit_id : '-') }}
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.dept_name') }}</b>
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
                                                            <b>{{ __('policy.policy_details') }}</b>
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
                                                                                <b>{{ __('policy.policy_id') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $PolicyData->unique_id }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('policy.policy_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $PolicyData->policy_name ?: '-' }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('policy.policy_type') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getpolicytype($PolicyData->policy_type) ?: '-' }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('policy.policy_date') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $PolicyData->policy_date ?: '-' }}
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('policy.policy_category') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                {{ getpolcat($PolicyData->category) ?: '-' }}
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('policy.policy_description') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                {{ strip_tags($PolicyData->policy_des) ?: '-' }}
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('policy.create_new_policy') }}</b>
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
                                                                    <b>{{ __('policy.policy_versions') }}</b>
                                                                </div>
                                                                <div class="table-responsive">
                                                                    <table
                                                                        class="table table-bordered align-middle text-center">
                                                                        <thead class="table-light">
                                                                            <tr>
                                                                                <th style="width: 20%">{{ __('policy.file') }}</th>
                                                                                <th style="width: 15%">{{ __('policy.version') }}</th>
                                                                                <th style="width: 35%">{{ __('policy.description') }}</th>
                                                                                <th style="width: 15%">{{ __('policy.uploaded_on') }}</th>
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
                                                                                                {{ __('policy.view_pdf') }}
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
                                                                    <b>{{ __('policy.reference_images') }}</b>
                                                                </div>

                                                                <div class="row g-3">
                                                                    @foreach ($referenceimage as $images)

                                                                        @php
                                                                            $fileFullpath = !empty($images->policy_ref_file_path)
                                                                                ? asset($images->policy_ref_file_path)
                                                                                : null;

                                                                            $extension = strtolower($images->policy_ref_file_ext ?? '');
                                                                        @endphp

                                                                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                                                            <div class="border rounded p-2 text-center h-100 bg-light d-flex align-items-center justify-content-center">

                                                                                {{-- IMAGE FILE --}}
                                                                                @if ($fileFullpath && in_array($extension, ['jpg','jpeg','png','gif','webp','jfif']))

                                                                                    <a data-fancybox="gallery" href="{{ $fileFullpath }}">
                                                                                        <img src="{{ $fileFullpath }}"
                                                                                            class="img-fluid"
                                                                                            style="max-height:150px; object-fit:contain;"
                                                                                            alt="Reference Image">
                                                                                    </a>
                                                                                @else

                                                                                    <a href="{{ $fileFullpath }}" target="_blank">
                                                                                        <div class="mt-1 text-primary">{{ __('policy.click_to_open_file') }}</div>
                                                                                    </a>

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
                                                                                        <b>{{ __('common.status') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        @if ($data->approval_type_id == 1)
                                                                                            <span
                                                                                                class="badge bg-success">{{ __('common.approved') }}</span>
                                                                                        @else
                                                                                            <span
                                                                                                class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('common.app_rej_DT') }}</b>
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
                                                                                        <b>{{ __('common.app_rej_by') }}</b>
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
                                                                                            <b>{{ __('common.rej_for_res') }}</b>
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
                                                                                            <b>{{ __('common.app_res') }}</b>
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
                                                                            <label class="form-label">{{ __('common.name') }}</label>
                                                                            <input type="text" readonly name="so_name"
                                                                                id='so_name' class="form-control"
                                                                                value="{{ getUsername($user_id) }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.designation') }}</label>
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
                                                                            <label class="form-label">{{ __('common.date_and_time') }}</label>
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
                                                                                class="form-label require">{{ __('common.reason') }}</label>
                                                                            <textarea id="approve_des" class="form-control" name='approve_des' rows="4" cols="4"></textarea>
                                                                            <span class="text-danger approve_des"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group m-t-10" style="text-align: center;">
                                                                <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                    <input type="submit" class="btn btn-success submit-buttons"
                                                                        name="approve" value="Approve" />
                                                                    <input type="submit" class="btn btn-danger submit-buttons"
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
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                },
                messages: {
                    approve_des: {
                        required: "Reason is required",
                        minlength: "{{ __('Remarks must be at least 3 characters') }}",
                        maxlength: "{{ __('Remarks must not exceed 255 characters') }}"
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
