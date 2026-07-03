@extends('admin.layouts.pdf-layout')
@section('title', ' ' . __('training.pdf_toolbox_title'))
@section('pdf')
<div style="width:100%;">
    <table class="table" style="width:100%;border: 0.5px solid;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                @foreach ($header as $key => $value)
                <td style='padding: 7px;border: 0.5px solid;font-weight:bold;text-align:center;'>
                    {{ $value }}
                </td>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php
            $i = 1;
            @endphp
            @foreach ($content as $key => $value)
            <tr>
                @php



                @endphp
                <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                    {{ $i }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{($value->tr_uni_id) }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{($value->emp_id) }}
                </td>
                  <td style='padding: 7px;border: 0.5px solid'>
                    {{($value->emp_name) }}
                </td>
               
                 <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                    @if($value->signature_uploaded)
                    <img src="{{ public_path('storage/'.$value->signature_uploaded) }}" width="60">
                    @else
                    -
                    @endif
                </td>
                 <td style='padding:7px;border:0.5px solid;text-align:center'>
                    @php
                    $attendance_method = $value->img_attendance_submit_method;
                    $attendance_status = $value->tr_attendence_status;
                    @endphp

                    @if($attendance_method == 1)
                    {{ $attendance_status == 1 ? __('training.present') : __('training.absent') }}
                    @else
                    {{ __('training.pending') }}
                    @endif
                </td>




            </tr>
            @php
            $i++;
            @endphp
            @endforeach
        </tbody>
    </table>
    <br>
</div>
@stop