@extends('admin.layouts.layout')
@section('title', __('training.view_toolbox_talk_meeting'))
@section('pageurl', admin_url('trng/training/list'))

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
                        <li class="breadcrumb-item">{{ __('training.training_management') }}</li>
                        <li class="breadcrumb-item">{{ __('training.view_toolbox_talk_meeting') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('training.view_toolbox_talk_meeting') }}</li>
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
                                        <h5 class="card-title">{{ __('training.view_toolbox_talk_meeting') }}</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <x-button-back href="{{ admin_url('trng/tool/list') }}"></x-button-back>

                                    </div>
                                </div>
                            </div>
                            <hr />

                            <div class="row">
                                <div class="col-12">
                                    <div class="card p-3">
                                        <div class="card-header m-0"
                                            style="background:#203669;padding:10px;color:#fff;">
                                            <b>{{ __('training.reporter_details') }}</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%"><b>{{ __('training.reporter') }}</b></td>
                                                        <td width="5%">:</td>
                                                        <td width="25%">{{ getUsername($hseData->tr_reporter_id) }}</td>

                                                        <td width="20%"><b>{{ __('common.des_name') }}</b></td>
                                                        <td width="5%">:</td>
                                                        <td width="25%">{{getDesignationname( $hseData->tr_reporter_desg_id) }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>{{ __('training.reported_date_time_short') }}</b></td>
                                                        <td>:</td>
                                                        <td colspan="4">{{ Displaydatetimeformat($hseData->tr_report_datetime) }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <div class="card p-3">
                                        <div class="card-header m-0"
                                            style="background:#203669;padding:10px;color:#fff;">
                                            <b>{{ __('common.operating_management_details') }}</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%"><b class="require">{{ __('common.company_name') }}</b></td>
                                                        <td width="5%">:</td>
                                                        <td width="25%">
                                                            {{ getCompanyname($hseData->tr_comp_id ?? '-') }}
                                                        </td>

                                                        <td width="20%"><b class="require">{{ __('common.loc_name') }}</b></td>
                                                        <td width="5%">:</td>
                                                        <td width="25%">
                                                            {{ getLocationname($hseData->tr_area_id ?? '-') }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b class="require">{{ __('common.unit_name') }}</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ getUnitname($hseData->tr_unit_id ?? '-') }}
                                                        </td>

                                                        <td><b class="require">{{ __('common.dept_name') }}</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ getDepartment($hseData->tr_dept_id ?? '-') }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <div class="card p-3">
                                        <div class="card-header m-0"
                                            style="background:#203669;padding:10px;color:#fff;">
                                            <b>{{ __('training.meeting_details') }}</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%"><b>{{ __('training.meeting_title') }}</b></td>
                                                        <td width="5%">:</td>
                                                        <td colspan="4">
                                                            {{ $hseData->tr_title ?? '-' }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>{{ __('training.faculty_name') }}</b></td>
                                                        <td>:</td>
                                                        <td colspan="4">
                                                            {{ $hseData->tr_conducted_by ?? '-' }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>{{ __('common.start_date') }}</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ $hseData->tr_start_date
                                                        ? Displaydateformat($hseData->tr_start_date)
                                                        : '-' }}
                                                        </td>

                                                        <td><b>{{ __('common.end_date') }}</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ $hseData->tr_end_date
                                                        ? Displaydateformat($hseData->tr_end_date)
                                                        : '-' }}
                                                        </td>

                                                    </tr>

                                                    <tr>
                                                        <td><b>{{ __('training.start_time') }}</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ $hseData->tr_start_time ?? '-' }}
                                                        </td>
                                                        <td><b>{{ __('training.end_time') }}</b></td>
                                                        <td>:</td>
                                                        <td colspan="4">
                                                            {{ $hseData->tr_end_time ?? '-' }}
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <div class="card p-3">
                                        <div class="card-header m-0"
                                            style="background:#203669;padding:10px;color:#fff;">
                                            <b>{{ __('common.employee_details') }}</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('training.employee_name') }}</th>
                                                        <th>{{ __('training.employee_id') }}</th>
                                                        <th>{{ __('training.designation') }}</th>
                                                        <th>{{ __('training.signature') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    @if(isset($internalEmployees) && count($internalEmployees) > 0)
                                                    @foreach($internalEmployees as $emp)
                                                    @php
                                                    $empData = getEmployeedata($emp->fk_employee_id);
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $empData->emp_name ?? '-' }}</td>
                                                        <td>{{ $empData->emp_id ?? '-' }}</td>
                                                        <td>{{ $empData->designation_name ?? '-' }}</td>
                                                        <td>
                                                            @if($emp->signature_uploaded)
                                                            <img src="{{ asset('storage/'.$emp->signature_uploaded) }}"
                                                                style="width:120px;height:80px;">
                                                            @else
                                                            -
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                    @else
                                                    <tr>
                                                        <td colspan="4" class="text-center">
                                                            {{ __('training.no_employee_records_found') }}
                                                        </td>
                                                    </tr>
                                                    @endif

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <div class="card p-3">
                                        <div class="card-header m-0"
                                            style="background:#203669;padding:10px;color:#fff;">
                                            <b>{{ __('training.other_employee_details') }}</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('common.name') }}</th>
                                                        <th>{{ __('training.phone_number') }}</th>
                                                        <th>{{ __('common.remarks') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    @if(isset($otherEmployees) && count($otherEmployees) > 0)
                                                    @foreach($otherEmployees as $other)
                                                    <tr>
                                                        <td>{{ $other->other_employee_name ?? '-' }}</td>
                                                        <td>{{ $other->other_phone_number ?? '-' }}</td>
                                                        <td>{{ $other->other_remarks ?? '-' }}</td>
                                                    </tr>
                                                    @endforeach
                                                    @else
                                                    <tr>
                                                        <td colspan="3" class="text-center">
                                                            {{ __('training.no_other_employees_found') }}
                                                        </td>
                                                    </tr>
                                                    @endif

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
    <!--end row-->
</div>
</div>

@stop

@push('script')
<script type="text/javascript"></script>
@endpush