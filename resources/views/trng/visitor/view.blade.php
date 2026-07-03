@extends('admin.layouts.layout')
@section('title', __('training.visitor_induction_view'))
@section('pageurl', admin_url('trng/visitor/list'))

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
                        <li class="breadcrumb-item">{{ __('training.visitor_induction') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('training.visitor_induction_view') }}</li>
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
                                        <h5 class="card-title">{{ __('training.visitor_induction_view') }}</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <x-button-back href="{{ admin_url('trng/visitor/list') }}"></x-button-back>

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
                                                        <td width="25%">{{ getUsername($visitorData->vst_reporter_id) }}</td>

                                                        <td width="20%"><b>{{ __('common.des_name') }}</b></td>
                                                        <td width="5%">:</td>
                                                        <td width="25%">{{ getDesignationname($visitorData->vst_reporter_desg_id) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>{{ __('training.reported_date_time_short') }}</b></td>
                                                        <td>:</td>
                                                        <td colspan="4">{{ Displaydatetimeformat($visitorData->vst_report_datetime) }}</td>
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
                        <td width="20%"><b class="">{{ __('common.company_name') }}</b></td>
                        <td width="5%">:</td>
                        <td width="25%">
                            {{ getCompanyname($visitorData->vst_comp_id ?? '-') }}
                        </td>

                        <td width="20%"><b class="">{{ __('common.loc_name') }}</b></td>
                        <td width="5%">:</td>
                        <td width="25%">
                            {{ getLocationname($visitorData->vst_area_id ?? '-') }}
                        </td>
                    </tr>

                    <tr>
                        <td><b class="">{{ __('common.unit_name') }}</b></td>
                        <td>:</td>
                        <td>
                            {{ getUnitname($visitorData->vst_unit_id ?? '-') }}
                        </td>

                        <td><b class="">{{ __('common.dept_name') }}</b></td>
                        <td>:</td>
                        <td>
                            {{ getDepartment($visitorData->vst_dept_id ?? '-') }}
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
            <b>{{ __('training.induction_details') }}</b>
        </div>

        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <tbody>
                    <tr>
                        <td width="20%"><b>{{ __('training.venue_description') }}</b></td>
                        <td width="5%">:</td>
                        <td colspan="4">
                            {{ $visitorData->vst_venue_desc ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>{{ __('training.induction_description') }}</b></td>
                        <td>:</td>
                        <td colspan="4">
                            {{ $visitorData->vst_induction_desc ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>{{ __('training.conducted_by') }}</b></td>
                        <td>:</td>
                        <td>
                            {{ $visitorData->vst_conducted_by ?? '-' }}
                        </td>

                        <td><b>{{ __('common.start_date') }}</b></td>
                        <td>:</td>
                        <td>
                            {{ $visitorData->vst_start_date
                                ? Displaydateformat($visitorData->vst_start_date)
                                : '-' }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>{{ __('common.end_date') }}</b></td>
                        <td>:</td>
                        <td>
                            {{ $visitorData->vst_end_date
                                ? Displaydateformat($visitorData->vst_end_date)
                                : '-' }}
                        </td>

                        <td><b>{{ __('training.start_time') }}</b></td>
                        <td>:</td>
                        <td>
                            {{ $visitorData->vst_start_time ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <td><b>{{ __('training.end_time') }}</b></td>
                        <td>:</td>
                        <td colspan="4">
                            {{ $visitorData->vst_end_time ?? '-' }}
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="col-12 mt-5">
    <div class="card p-3">

        <div class="card-header m-0"
            style="background:#203669;padding:10px;color:#fff;">
            <b>{{ __('training.visitor_details') }} ({{ count($visitorDetails) }})</b>
        </div>

        <div class="card-body p-0">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:25%">{{ __('training.visitor_name') }}</th>
                        <th style="width:25%">{{ __('training.signature') }}</th>
                        <th style="width:20%">{{ __('training.ppe') }}</th>
                        <th style="width:20%">{{ __('common.status') }}</th>
                        <th style="width:20%">{{ __('common.remarks') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($visitorDetails as $visitor)
                    <tr>
                        <td>{{ $visitor->name }}</td>

                        <td>
                            @if($visitor->signature_uploaded)
                            <img src="{{ asset('storage/'.$visitor->signature_uploaded) }}"
                                width="120" class="img-thumbnail">
                            @else
                            -
                            @endif
                        </td>

                        <td>
                            {{ getPpe($visitor->extra_ppe) }}
                        </td>

                        <td>
                            {{ $visitor_allowance[$visitor->is_allowed] ?? '-' }}
                        </td>

                        <td>
                            {{ $visitor->remarks ?? '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">{{ __('training.no_visitors_found') }}</td>
                    </tr>
                    @endforelse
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