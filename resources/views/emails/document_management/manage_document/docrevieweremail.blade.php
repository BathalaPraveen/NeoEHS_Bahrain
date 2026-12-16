@extends('emails.layouts.email')
@section('content')
@include('emails.document_management.manage_document._stage_table', [
    'introText' => __('document.document_waiting_mail_subject', ['stage' => __('common.reviewer')]),
    'headingText' => __('document.reviewer_approval_details'),
])
@stop
