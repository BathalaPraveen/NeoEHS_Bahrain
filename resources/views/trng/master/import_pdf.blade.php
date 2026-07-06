@extends('admin.layouts.pdf-layout')
@section('title', __('training.question_pdf'))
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
                <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                    {{ $i }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    @if($value->type == 1)
                    {{ __('training.visitor') }}
                    @else
                    {{ __('common.employee') }}
                    @endif
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ ($value->question) }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ Displaydateformat($value->created_at) }}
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
