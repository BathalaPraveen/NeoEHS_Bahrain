@extends('emails.layouts.email')
@section('content')
@include('emails.document_management.manage_document._stage_table', [
    'introText' => __('document.document_waiting_mail_subject', ['stage' => __('common.approver')]),
    'headingText' => __('document.approver_approval_details'),
])
@stop
