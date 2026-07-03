@extends('errors::customerrorlayout')
@section('title', __('master.forbidden'))
@section('code', '403')
@section('message', __($exception->getMessage() ?: __('master.forbidden')))
