@extends('admin.layouts.layout')
@section('title', 'View Visitor Induction')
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
                        <li class="breadcrumb-item">Training Management</li>
                        <li class="breadcrumb-item">Visitor Induction</li>
                        <li class="breadcrumb-item active" aria-current="page">Visitor Induction view</li>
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
                                        <h5 class="card-title">View Visitor Induction</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <x-button-back href="{{ admin_url('trng/visitor/list') }}"></x-button-back>

                                    </div>
                                </div>
                            </div>
                            <hr />
{{-- @dd($visitorData); --}}
                            <div class="row">
                                <div class="col-12">
                                    <div class="card p-3">
                                        <div class="card-header m-0"
                                            style="background:#203669;padding:10px;color:#fff;">
                                            <b>Reporter Details</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%"><b>Reporter</b></td>
                                                        <td width="5%">:</td>
                                                        <td width="25%">{{ getUsername($visitorData->vst_reporter_id) }}</td>

                                                        <td width="20%"><b>{{ __('common.des_name') }}</b></td>
                                                        <td width="5%">:</td>
                                                        <td width="25%">{{ getDesignationname($visitorData->vst_reporter_desg_id) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Reported Date & Time</b></td>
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
                                            <b>Operating Management Details</b>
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
                                            <b>Induction Details</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%"><b>Venue Description</b></td>
                                                        <td width="5%">:</td>
                                                        <td colspan="4">
                                                            {{ $visitorData->vst_venue_desc ?? '-' }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>Induction Description</b></td>
                                                        <td>:</td>
                                                        <td colspan="4">
                                                            {{ $visitorData->vst_induction_desc ?? '-' }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>Conducted By</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ $visitorData->vst_conducted_by ?? '-' }}
                                                        </td>

                                                        <td><b>Start Date</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ $visitorData->vst_start_date
                                ? Displaydateformat($visitorData->vst_start_date)
                                : '-' }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>End Date</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ $visitorData->vst_end_date
                                ? Displaydateformat($visitorData->vst_end_date)
                                : '-' }}
                                                        </td>

                                                        <td><b>Start Time</b></td>
                                                        <td>:</td>
                                                        <td>
                                                            {{ $visitorData->vst_start_time ?? '-' }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><b>End Time</b></td>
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
                                            <b>Visitor Details ({{ count($visitorDetails) }})</b>
                                        </div>

                                        <div class="card-body p-0">
                                            <table class="table table-bordered align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width:25%">Visitor Name</th>
                                                        <th style="width:25%">Signature</th>
                                                        <th style="width:20%">PPE</th>
                                                        <th style="width:20%">Status</th>
                                                        <th style="width:20%">Remarks</th>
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
                                                        <td colspan="5" class="text-center">No Visitors Found</td>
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
