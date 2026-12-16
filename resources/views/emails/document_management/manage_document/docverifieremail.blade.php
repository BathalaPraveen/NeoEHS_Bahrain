@extends('emails.layouts.email')
@section('content')
@include('emails.document_management.manage_document._stage_table', [
    'introText' => __('document.document_waiting_mail_subject', ['stage' => __('common.verifier')]),
    'headingText' => __('document.verifier_approval_details'),
])
@stop
