@extends('admin.layouts.pdf-layout')
@section('title', 'Safety Meeting Details PDF')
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
                    @php
                        $currentDateandTime = date('d-m-Y H:i:s');
                        $TRA_TH_START_DATE_TIME = Displaydatetimeformat($value->theorystartdttime);
                        $TRA_TH_END_DATE_TIME = Displaydatetimeformat($value->theoryenddttime);
                        $attendance_status = $value->attendance_status ?? null;

                        if (
                            $currentDateandTime >= $TRA_TH_START_DATE_TIME &&
                            $currentDateandTime <= $TRA_TH_END_DATE_TIME
                        ) {
                            $titileStat1 = 'In Progress';
                        } elseif ($TRA_TH_START_DATE_TIME > $currentDateandTime) {
                            $titileStat1 = 'Scheduled';
                        } elseif ($TRA_TH_END_DATE_TIME < $currentDateandTime && $attendance_status === null) {
                            $titileStat1 = 'Over Due';
                        } elseif (
                            $TRA_TH_START_DATE_TIME < $currentDateandTime &&
                            $TRA_TH_END_DATE_TIME < $currentDateandTime &&
                            $attendance_status !== null
                        ) {
                            $titileStat1 = 'Completed';
                        } else {
                            $titileStat1 = 'Unknown';
                    } @endphp <tr>
                        <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                            {{ $i }}
                        </td>

                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->meeting_unique_id }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->company_name }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->location_name }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->unit_name }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->department_name }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->meeting_title }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydateformat($value->sdate) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydateformat($value->edate) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $titileStat1 }}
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
