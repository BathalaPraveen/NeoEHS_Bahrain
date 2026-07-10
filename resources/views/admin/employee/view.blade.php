@extends('admin.layouts.layout')
@section('title', __('administration.emp_view'))
@section('pageurl', admin_url('employee/list'))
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
                        <li class="breadcrumb-item" aria-current="page">{{ __('administration.administration') }}</li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('administration.emp_manag') }}</li>
                        <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('employee/list') }}">{{ __('administration.employee_list') }}</a> </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('administration.emp_view') }}</li>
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
                                        <h5 class="card-title">{{ __('administration.emp_view') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('employee/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <div class="row">
                                <!-- Personal Details Card -->
                                <div class="col-12">
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <b>{{ __('common.personal_details') }}</b>
                                        </div>
                                        <div class="card-body p-0">
                                            <table class="table table-bordered" style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b>{{ __('common.emp_id') }}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ isset($employee->emp_id) ? $employee->emp_id : '-' }}
                                                        </td>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b>{{ __('common.emp_name') }}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ isset($employee->emp_name) ? $employee->emp_name : '-' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;"><b>{{ __('common.gender') }}</b></td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ isset($employee->gender) ? $employee->gender : '-' }}
                                                        </td>
                                                        <td style="width: 20%; text-align: left;"><b>{{__('common.email')}}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ isset($employee->email) ? $employee->email : '-' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;"><b>{{__('administration.joining_date')}}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ $employee->joining_date ? Displaydateformat($employee->joining_date) : '-' }}
                                                        </td>
                                                        <td style="width: 20%; text-align: left;"><b>{{ __('administration.emp_type') }}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ getEmployeetype(isset($employee->employee_type) ? $employee->employee_type : '-') }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b>{{__('common.dob')}}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ $employee->dob ? Displaydateformat($employee->dob) : '-' }}
                                                        </td>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b>{{__('common.ph_num')}}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ isset($employee->mobile_no) ? $employee->mobile_no : '-' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b>{{ __('common.past_experience') }}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ isset($employee->experience) ? $employee->experience : '-' }}
                                                        </td>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b>{{ __('common.nationality') }}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ isset($employee->nationality) ? $employee->nationality : '-' }}
                                                        </td>
                                                    </tr>
                                                     <tr>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b>{{ __('common.user_role')}}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ getRoleName($employee->user_role) ?? '-' }}
                                                        </td>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b>{{ __('common.des_name')}}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ getDesignationname($employee->designation) ?? '-' }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!-- Location Details Card -->
                                <div class="col-12">
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <b>{{__('common.loc_details')}}</b>
                                        </div>
                                        <div class="card-body p-0">
                                            <table class="table table-bordered" style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b>{{ __('common.company_name') }}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ getCompanyname(isset($employee->company) ? $employee->company : '-') }}
                                                        </td>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b>{{ __('common.loc_name') }}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ getLocationname(isset($employee->location) ? $employee->location : '-') }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b>{{ __('common.unit_name') }}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ getUnitname(isset($employee->unit) ? $employee->unit : '-') }}
                                                        </td>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b>{{ __('common.dept_name') }}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            {{ getDepartment(isset($employee->department) ? $employee->department : '-') }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;">
                                                            <b>{{ __('common.proj_name') }}</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;" colspan="4">
                                                            {{ getProjectname(isset($employee->project) ? $employee->project : '-') }}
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
