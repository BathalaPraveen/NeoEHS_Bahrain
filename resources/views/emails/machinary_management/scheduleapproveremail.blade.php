@extends('emails.layouts.email')
@section('content')
@include('emails.machinary_management._stage_table', [
    'introText' => __('machinery.schedule_waiting_mail_subject', ['stage' => __('common.approver')]),
    'headingText' => __('machinery.approver_approval_details'),
])
@stop
