@extends('admin.layouts.pdf-layout')
@section('title', 'HIRA Details PDF')
@section('pdf')
<div style="width:100%;">
    <table class="table" style="width:100%; border:0.5px solid;">
        <thead>
            <tr style="background-color:#f2f2f2;">
                @foreach ($header as $value)
                    <td style="padding:7px; border:0.5px solid; font-weight:bold; text-align:center;">
                        {{ $value }}
                    </td>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @php $i = 1; @endphp

            @foreach ($content as $value)
                <tr>
                    <!-- S.No -->
                    <td style="padding:7px; border:0.5px solid; text-align:center;">
                        {{ $i }}
                    </td>

                    <!-- Permit Type -->
                    <td style="padding:7px; border:0.5px solid;">
                        {{ ALL_PERMIT_DROP[$value->permit] ?? '-' }}
                    </td>

                    <!-- HIRA Number -->
                    <td style="padding:7px; border:0.5px solid;">
                        {{ $value->hira }}
                    </td>

                    <!-- Approval Status -->
                    <td style="padding:7px; border:0.5px solid; text-align:center;">
                        @if ($value->approve_status == 1)
                            HIRA Approved
                        @elseif ($value->approve_status == 2)
                            HIRA Rejected
                        @else
                            Approval Pending
                        @endif
                    </td>

                    <!-- Created Date -->
                    <td style="padding:7px; border:0.5px solid; text-align:center;">
                        {{ Displaydateformat($value->created_at) }}
                    </td>
                </tr>

                @php $i++; @endphp
            @endforeach
        </tbody>
    </table>

    <br>
</div>
@stop
