@extends('admin.layouts.pdf-layout')
@section('title', 'Contractor Registration PDF')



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
                            {{ $value->safety_briefing_auto_id }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->title_project_job_awarded }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getBusinessname($value->business_unit) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->no_of_workers }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydatetimeformat($value->date) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getusername($value->created_by) }}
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
@endsection
