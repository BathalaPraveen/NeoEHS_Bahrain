@extends('emails.layouts.email')
@section('content')
@include('emails.document_management.manage_document._stage_table', [
    'introText' => __('document.document_rejected_mail_subject', ['stage' => $details['stage_label'] ?? '']),
    'headingText' => __('document.document_rejected_details'),
])
@stop
