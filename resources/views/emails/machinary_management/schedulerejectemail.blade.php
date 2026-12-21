@extends('emails.layouts.email')
@section('content')
@include('emails.machinary_management._stage_table', [
    'introText' => __('machinery.schedule_rejected_mail_subject', ['stage' => $details['stage_label'] ?? '']),
    'headingText' => __('machinery.schedule_rejected_details'),
])
@stop
