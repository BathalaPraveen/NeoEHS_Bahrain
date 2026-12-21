@extends('admin.layouts.pdf-layout')
@section('title', __('project.project_pdf_title'))
@section('pdf')
    <div style="width:100%;" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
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
                        $currentDate = date('Y-m-d');
                        $TRA_TH_START_DATE_TIME = $value->sdate;
                        $TRA_TH_END_DATE_TIME = $value->edate;

                        if ($currentDate >= $TRA_TH_START_DATE_TIME && $currentDate <= $TRA_TH_END_DATE_TIME) {
                            $titileStat1 = __('project.project_status_in_progress');
                        } elseif ($TRA_TH_START_DATE_TIME > $currentDate) {
                            $titileStat1 = __('project.project_status_scheduled');
                        } elseif ($TRA_TH_START_DATE_TIME < $currentDate && $TRA_TH_END_DATE_TIME < $currentDate) {
                            $titileStat1 = __('project.project_status_completed');
                        } else {
                            $titileStat1 = '-';
                    } @endphp <tr>
                        <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                            {{ $i }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->project_unique_id }}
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
                            {{ getProjectname($value->project_title) }}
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
