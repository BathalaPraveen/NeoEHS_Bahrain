@extends('emails.layouts.email')
@section('content')
@include('emails.machinary_management._stage_table', [
    'introText' => __('machinery.schedule_waiting_mail_subject', ['stage' => __('common.reviewer')]),
    'headingText' => __('machinery.reviewer_approval_details'),
])
@stop
