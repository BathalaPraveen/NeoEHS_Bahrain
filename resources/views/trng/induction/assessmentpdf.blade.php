@extends('admin.layouts.pdf-layout')
@section('title', 'HSE Induction Employee Test Report')

<style>
    * {
        font-family: calibri;
        color: #333;
        font-size: 11px;
        line-height: 15px;
    }

    .full-width {
        width: 100%;
    }

    .table {
        width: 100%;
        border: 1px solid #bfbebe;
        margin-bottom: 15px;
    }

    .table td {
        padding: 6px;
        vertical-align: top;
    }

    .thead {
        background-color: #004EA3;
        color: #fff;
        font-weight: bold;
    }
</style>

@section('pdf')

@php
$employeeName = $testData[0]->employee_name ?? '-';
$trUniId = $getdata->tr_uni_id ?? '-';
@endphp


{{-- ================= BASIC DETAILS ================= --}}
<table class="table full-width">
    <tr class="thead">
        <td colspan="3">Basic Details</td>
    </tr>
    <tr>
        <td><b>Employee Name</b></td>
        <td>:</td>
        <td>{{ $employeeName }}</td>
    </tr>
    <tr>
        <td><b>HSE Induction ID</b></td>
        <td>:</td>
        <td>{{ $trUniId }}</td>
    </tr>
    <tr>
        <td><b>Score</b></td>
        <td>:</td>
        <td>{{ $score }}</td>
    </tr>
</table>

{{-- ================= ASSESSMENT DETAILS ================= --}}
<table class="table full-width">
    <tr class="thead">
        <td colspan="4">Assessment Details</td>
    </tr>

    @if(!empty($testData) && count($testData) > 0)

    @foreach($testData as $index => $row)

    @php
    $answerMap = [
    1 => $row->option_a,
    2 => $row->option_b,
    3 => $row->option_c,
    4 => $row->option_d,
    ];
    @endphp <tr>
        <td colspan="4">
            <b>Question {{ $index + 1 }}:</b>
            {{ $row->question }}

            @if(!empty($row->question_path))
            <br>
            <img src="{{ public_path($row->question_path) }}" width="60">
            @endif
        </td>
    </tr>

    {{-- Options --}}
    <tr>
        <td>
            <b>A:</b> {{ $row->option_a }}
            @if(!empty($row->option_a_path))
            <br>
            <img src="{{ public_path($row->option_a_path) }}" width="50">
            @endif
        </td>

        <td>
            <b>B:</b> {{ $row->option_b }}
            @if(!empty($row->option_b_path))
            <br>
            <img src="{{ public_path($row->option_b_path) }}" width="50">
            @endif
        </td>

        <td>
            <b>C:</b> {{ $row->option_c }}
            @if(!empty($row->option_c_path))
            <br>
            <img src="{{ public_path($row->option_c_path) }}" width="50">
            @endif
        </td>

        <td>
            <b>D:</b> {{ $row->option_d }}
            @if(!empty($row->option_d_path))
            <br>
            <img src="{{ public_path($row->option_d_path) }}" width="50">
            @endif
        </td>
    </tr>

    {{-- Correct Answer --}}
    <tr>
        <td colspan="4">
            <b>Correct Answer:</b> {{ $answerMap[$row->correct_ans] ?? '-' }}

        </td>
    </tr>

    {{-- Given Answer --}}
    <tr>
        <td colspan="4">
            <b>Your Answer:</b> {{ $answerMap[$row->given_ans] ?? '-' }}

        </td>
    </tr>

    {{-- Divider --}}
    <tr>
        <td colspan="4">
            <hr>
        </td>
    </tr>

    @endforeach

    @else
    <tr>
        <td colspan="4" align="center"><b>No Data Available</b></td>
    </tr>
    @endif
</table>

@endsection