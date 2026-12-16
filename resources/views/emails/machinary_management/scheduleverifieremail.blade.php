@extends('emails.layouts.email')
@section('content')
@include('emails.machinary_management._stage_table', [
    'introText' => __('machinery.schedule_waiting_mail_subject', ['stage' => __('common.verifier')]),
    'headingText' => __('machinery.verifier_approval_details'),
])
@stop
