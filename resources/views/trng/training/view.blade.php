@extends('admin.layouts.layout')
@section('title', __('training.hse_training_view'))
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
                        <li class="breadcrumb-item">{{ __('training.hse_training') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('training.hse_training_view') }}</li>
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
                                        <h5 class="card-title">{{ __('training.hse_training_view') }}</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <x-button-back href="{{ admin_url('trng/training/list') }}"></x-button-back>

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
                                                        <td width="25%">{{ getUsername($trData->tr_reporter_id) }}</td>

                                                        <td width="20%"><b>{{ __('common.des_name') }}</b></td>
                                                        <td width="5%">:</td>
                                                        <td width="25%">{{getDesignationname( $trData->tr_reporter_desg_id) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>{{ __('training.reported_date_time_short') }}</b></td>
                                                        <td>:</td>
                                                        <td colspan="4">{{ Displaydatetimeformat($trData->tr_report_datetime) }}</td>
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
                                            <b>{{ __('training.operating_mgmt_details') }}</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%"><b class="">{{ __('common.company_name') }}</b></td>
                                                        <td width="5%">:</td>
                                                        <td width="25%">
                                                            {{ getCompanyname($trData->tr_comp_id ?? '-') }}
                                                        </td>

                                                        <td width="20%"><b class="">{{ __('common.loc_name') }}</b></td>
                                                        <td width="5%">:</td>
                                                        <td width="25%">
                                                            {{ getLocationname($trData->tr_area_id ?? '-') }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b class="">{{ __('common.unit_name') }}</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ getUnitname($trData->tr_unit_id ?? '-') }}
                                                        </td>

                                                        <td><b class="">{{ __('common.dept_name') }}</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ getDepartment($trData->tr_dept_id ?? '-') }}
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
                                            <b>{{ __('training.training_details') }}</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%"><b>{{ __('training.training_title') }}</b></td>
                                                        <td width="5%">:</td>
                                                        <td colspan="4">
                                                            {{ $trData->tr_title ?? '-' }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>{{ __('training.faculty_name') }}</b></td>
                                                        <td>:</td>
                                                        <td colspan="4">
                                                            {{ $trData->tr_conducted_by ?? '-' }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>{{ __('common.start_date') }}</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ $trData->tr_start_date
                                                        ? Displaydateformat($trData->tr_start_date)
                                                        : '-' }}
                                                        </td>

                                                        <td><b>{{ __('common.end_date') }}</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ $trData->tr_end_date
                                                        ? Displaydateformat($trData->tr_end_date)
                                                        : '-' }}
                                                        </td>

                                                    </tr>

                                                    <tr>
                                                        <td><b>{{ __('training.start_time') }}</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ $trData->tr_start_time ?? '-' }}
                                                        </td>
                                                        <td><b>{{ __('training.end_time') }}</b></td>
                                                        <td>:</td>
                                                        <td colspan="4">
                                                            {{ $trData->tr_end_time ?? '-' }}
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
                                                <tbody>

                                                    <tr>
                                                        <td width="20%"><b>{{ __('training.unit') }}</b></td>
                                                        <td width="5%">:</td>
                                                        <td>
                                                            {{ !empty($viewUnits) ? implode(', ', $viewUnits) : '-' }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>{{ __('training.designation') }}</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ !empty($viewDesignations) ? implode(', ', $viewDesignations) : '-' }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>{{ __('training.employees') }}</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ !empty($viewEmployees) ? implode(', ', $viewEmployees) : '-' }}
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
                                            <b>{{ __('training.other_employee_details') }}</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <tbody>

                                                    <tr>
                                                        <td width="20%"><b>{{ __('common.name') }}</b></td>
                                                        <td width="5%">:</td>
                                                        <td>
                                                            @if(isset($otherList) && $otherList->count())
                                                            {{ $otherList->pluck('other_employee_name')->implode(', ') }}
                                                            @else
                                                            -
                                                            @endif
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>{{ __('training.phone_number') }}</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            @if(isset($otherList) && $otherList->count())
                                                            {{ $otherList->pluck('other_phone_number')->implode(', ') }}
                                                            @else
                                                            -
                                                            @endif
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>{{ __('common.remarks') }}</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            @if(isset($otherList) && $otherList->count())
                                                            {{ $otherList->pluck('other_remarks')->implode(', ') }}
                                                            @else
                                                            -
                                                            @endif
                                                        </td>
                                                    </tr>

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